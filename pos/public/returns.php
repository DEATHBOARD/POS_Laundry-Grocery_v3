<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/audit.php');
require_role(['admin','cashier','inventory']);

$err = null;
$ok = null;
$schema_missing = false;

$pdo->exec("
  CREATE TABLE IF NOT EXISTS returns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    return_date DATE NOT NULL,
    product_id INT NOT NULL,
    qty DECIMAL(12,2) NOT NULL DEFAULT 0,
    reason VARCHAR(200) NOT NULL,
    refund_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
    processed_by VARCHAR(80) NULL,
    created_by INT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

try {
  $products = $pdo->query("
    SELECT id, product_name
    FROM products
    WHERE is_active=1
    ORDER BY product_name
  ")->fetchAll();
} catch (PDOException $e) {
  if ((int)($e->errorInfo[1] ?? 0) === 1146) {
    $schema_missing = true;
    $products = [];
  } else {
    throw $e;
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  try {
    if ($schema_missing) {
      throw new Exception("Database schema is missing. Please import database/database.sql first.");
    }
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
      $return_date = $_POST['return_date'] ?? '';
      $product_id = (int)($_POST['product_id'] ?? 0);
      $qty = (float)($_POST['qty'] ?? 0);
      $reason = trim($_POST['reason'] ?? '');
      $refund_amount = (float)($_POST['refund_amount'] ?? 0);
      $processed_by = trim($_POST['processed_by'] ?? '');
      if ($return_date === '' || $product_id <= 0 || $reason === '') {
        throw new Exception("Date, product, and reason are required.");
      }
      $stmt = $pdo->prepare("
        INSERT INTO returns (return_date, product_id, qty, reason, refund_amount, processed_by, created_by)
        VALUES (?,?,?,?,?,?,?)
      ");
      $stmt->execute([
        $return_date,
        $product_id,
        $qty,
        $reason,
        $refund_amount,
        $processed_by !== '' ? $processed_by : null,
        $_SESSION['uid'] ?? null
      ]);
      $rid = (int)$pdo->lastInsertId();
      audit($pdo, $_SESSION['uid'] ?? null, "CREATE_RETURN", "returns", $rid, $reason);
      $ok = "Return recorded.";
    }

    if ($action === 'edit') {
      $id = (int)($_POST['id'] ?? 0);
      $return_date = $_POST['return_date'] ?? '';
      $product_id = (int)($_POST['product_id'] ?? 0);
      $qty = (float)($_POST['qty'] ?? 0);
      $reason = trim($_POST['reason'] ?? '');
      $refund_amount = (float)($_POST['refund_amount'] ?? 0);
      $processed_by = trim($_POST['processed_by'] ?? '');
      if ($id <= 0 || $return_date === '' || $product_id <= 0 || $reason === '') {
        throw new Exception("Date, product, and reason are required.");
      }
      $stmt = $pdo->prepare("
        UPDATE returns
        SET return_date=?, product_id=?, qty=?, reason=?, refund_amount=?, processed_by=?
        WHERE id=?
      ");
      $stmt->execute([
        $return_date,
        $product_id,
        $qty,
        $reason,
        $refund_amount,
        $processed_by !== '' ? $processed_by : null,
        $id
      ]);
      audit($pdo, $_SESSION['uid'] ?? null, "UPDATE_RETURN", "returns", $id, $reason);
      $ok = "Return updated.";
    }

    if ($action === 'delete') {
      $id = (int)($_POST['id'] ?? 0);
      if ($id <= 0) {
        throw new Exception("Invalid return.");
      }
      $stmt = $pdo->prepare("DELETE FROM returns WHERE id=?");
      $stmt->execute([$id]);
      audit($pdo, $_SESSION['uid'] ?? null, "DELETE_RETURN", "returns", $id, "delete");
      $ok = "Return deleted.";
    }
  } catch (Exception $e) {
    $err = $e->getMessage();
  }
}

$q = trim($_GET['q'] ?? '');
$params = [];
$sql = "
  SELECT r.*, p.product_name
  FROM returns r
  JOIN products p ON p.id=r.product_id
";
if ($q !== '') {
  $sql .= " WHERE p.product_name LIKE ? OR r.reason LIKE ? OR r.processed_by LIKE ?";
  $params[] = "%$q%";
  $params[] = "%$q%";
  $params[] = "%$q%";
}
$sql .= " ORDER BY r.return_date DESC, r.id DESC LIMIT 200";
$rows = [];
if (!$schema_missing) {
  try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();
  } catch (PDOException $e) {
    if ((int)($e->errorInfo[1] ?? 0) === 1146) {
      $schema_missing = true;
      $rows = [];
    } else {
      throw $e;
    }
  }
}

include "_header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Returns</h4>
  <form class="d-flex" method="get">
    <input class="form-control me-2" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search product / reason / processed by">
    <button class="btn btn-outline-primary">Search</button>
  </form>
</div>
<?php if ($schema_missing): ?>
  <div class="alert alert-warning">Database schema is missing. Please import database/database.sql first.</div>
<?php endif; ?>

<?php if($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<?php if($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

<style>
  .return-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    align-items: center;
  }
  .return-meta {
    color: #6c7077;
    font-size: 0.8rem;
  }
</style>

<div class="card shadow-sm mb-4">
  <div class="card-header">Add Return</div>
  <div class="card-body">
    <form method="post" class="row g-2">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
      <input type="hidden" name="action" value="add">
      <div class="col-md-2">
        <label class="form-label" for="return_date">Date</label>
        <input class="form-control" id="return_date" name="return_date" type="date" required>
      </div>
      <div class="col-md-4">
        <label class="form-label" for="product_id">Product</label>
        <select class="form-select" id="product_id" name="product_id" required>
          <option value="">Select product</option>
          <?php foreach ($products as $p): ?>
            <option value="<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['product_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label" for="qty">Qty</label>
        <input class="form-control" id="qty" name="qty" type="number" step="0.01" value="1">
      </div>
      <div class="col-md-2">
        <label class="form-label" for="refund_amount">Refund</label>
        <input class="form-control" id="refund_amount" name="refund_amount" type="number" step="0.01" value="0">
      </div>
      <div class="col-md-4">
        <label class="form-label" for="reason">Reason</label>
        <input class="form-control" id="reason" name="reason" placeholder="Return reason" required>
      </div>
      <div class="col-md-4">
        <label class="form-label" for="processed_by">Processed by (optional)</label>
        <input class="form-control" id="processed_by" name="processed_by" placeholder="Staff name">
      </div>
      <div class="col-md-4">
        <button class="btn btn-primary">Create</button>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-header">Return List</div>
  <div class="table-responsive">
    <table class="table table-sm table-striped mb-0">
      <thead>
        <tr>
          <th>Date</th>
          <th>Product</th>
          <th>Qty</th>
          <th>Refund</th>
          <th>Reason</th>
          <th>Processed by</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($rows as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['return_date']) ?></td>
            <td>
              <div><?= htmlspecialchars($r['product_name']) ?></div>
              <div class="return-meta">ID #<?= (int)$r['id'] ?></div>
            </td>
            <td><?= number_format((float)$r['qty'],2) ?></td>
            <td><?= number_format((float)$r['refund_amount'],2) ?></td>
            <td><?= htmlspecialchars($r['reason']) ?></td>
            <td><?= htmlspecialchars($r['processed_by'] ?? '-') ?></td>
            <td>
              <div class="return-actions">
                <button
                  type="button"
                  class="btn btn-sm btn-outline-primary"
                  data-bs-toggle="modal"
                  data-bs-target="#editReturnModal"
                  data-id="<?= (int)$r['id'] ?>"
                  data-return_date="<?= htmlspecialchars($r['return_date'], ENT_QUOTES) ?>"
                  data-product_id="<?= (int)$r['product_id'] ?>"
                  data-qty="<?= htmlspecialchars((string)$r['qty'], ENT_QUOTES) ?>"
                  data-refund_amount="<?= htmlspecialchars((string)$r['refund_amount'], ENT_QUOTES) ?>"
                  data-reason="<?= htmlspecialchars($r['reason'], ENT_QUOTES) ?>"
                  data-processed_by="<?= htmlspecialchars($r['processed_by'] ?? '', ENT_QUOTES) ?>"
                >Edit</button>
                <button
                  type="button"
                  class="btn btn-sm btn-outline-danger"
                  data-bs-toggle="modal"
                  data-bs-target="#deleteReturnModal"
                  data-id="<?= (int)$r['id'] ?>"
                  data-product="<?= htmlspecialchars($r['product_name'], ENT_QUOTES) ?>"
                  data-return_date="<?= htmlspecialchars($r['return_date'], ENT_QUOTES) ?>"
                >Delete</button>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="editReturnModal" tabindex="-1" aria-labelledby="editReturnModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="editReturnModalLabel">Edit Return</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
          <input type="hidden" name="action" value="edit">
          <input type="hidden" name="id" id="edit_return_id">
          <div class="row g-2">
            <div class="col-md-3">
              <label class="form-label" for="edit_return_date">Date</label>
              <input class="form-control" id="edit_return_date" name="return_date" type="date" required>
            </div>
            <div class="col-md-5">
              <label class="form-label" for="edit_product_id">Product</label>
              <select class="form-select" id="edit_product_id" name="product_id" required>
                <?php foreach ($products as $p): ?>
                  <option value="<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['product_name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-2">
              <label class="form-label" for="edit_qty">Qty</label>
              <input class="form-control" id="edit_qty" name="qty" type="number" step="0.01">
            </div>
            <div class="col-md-2">
              <label class="form-label" for="edit_refund_amount">Refund</label>
              <input class="form-control" id="edit_refund_amount" name="refund_amount" type="number" step="0.01">
            </div>
            <div class="col-md-6">
              <label class="form-label" for="edit_reason">Reason</label>
              <input class="form-control" id="edit_reason" name="reason" required>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="edit_processed_by">Processed by</label>
              <input class="form-control" id="edit_processed_by" name="processed_by">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="deleteReturnModal" tabindex="-1" aria-labelledby="deleteReturnModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="deleteReturnModalLabel">Delete Return</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" id="delete_return_id">
          <p class="mb-0">Delete return for <strong id="delete_return_product"></strong> on <strong id="delete_return_date"></strong>?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button class="btn btn-danger">Delete</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  (function () {
    var editModal = document.getElementById('editReturnModal');
    if (editModal) {
      editModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        if (!button) return;
        document.getElementById('edit_return_id').value = button.getAttribute('data-id') || '';
        document.getElementById('edit_return_date').value = button.getAttribute('data-return_date') || '';
        document.getElementById('edit_product_id').value = button.getAttribute('data-product_id') || '';
        document.getElementById('edit_qty').value = button.getAttribute('data-qty') || '0';
        document.getElementById('edit_refund_amount').value = button.getAttribute('data-refund_amount') || '0';
        document.getElementById('edit_reason').value = button.getAttribute('data-reason') || '';
        document.getElementById('edit_processed_by').value = button.getAttribute('data-processed_by') || '';
      });
    }

    var deleteModal = document.getElementById('deleteReturnModal');
    if (deleteModal) {
      deleteModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        if (!button) return;
        document.getElementById('delete_return_id').value = button.getAttribute('data-id') || '';
        document.getElementById('delete_return_product').textContent = button.getAttribute('data-product') || 'this product';
        document.getElementById('delete_return_date').textContent = button.getAttribute('data-return_date') || 'this date';
      });
    }
  })();
</script>

<?php include "_footer.php"; ?>
