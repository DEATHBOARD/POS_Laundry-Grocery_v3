<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/audit.php');
require_role(['admin','inventory']);

$err = null;
$ok = null;

$pdo->exec("
  CREATE TABLE IF NOT EXISTS purchase_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    po_number VARCHAR(50) NOT NULL UNIQUE,
    supplier_name VARCHAR(120) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Draft',
    total_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
    notes TEXT NULL,
    created_by INT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$statuses = ['Draft', 'Ordered', 'Received', 'Cancelled'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  try {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
      $po_number = trim($_POST['po_number'] ?? '');
      $supplier_name = trim($_POST['supplier_name'] ?? '');
      $status = $_POST['status'] ?? 'Draft';
      $total_amount = (float)($_POST['total_amount'] ?? 0);
      $notes = trim($_POST['notes'] ?? '');
      if ($po_number === '' || $supplier_name === '') {
        throw new Exception("PO number and supplier are required.");
      }
      if (!in_array($status, $statuses, true)) {
        throw new Exception("Invalid status.");
      }
      $stmt = $pdo->prepare("
        INSERT INTO purchase_orders (po_number, supplier_name, status, total_amount, notes, created_by)
        VALUES (?,?,?,?,?,?)
      ");
      $stmt->execute([$po_number, $supplier_name, $status, $total_amount, $notes !== '' ? $notes : null, $_SESSION['uid'] ?? null]);
      $po_id = (int)$pdo->lastInsertId();
      audit($pdo, $_SESSION['uid'] ?? null, "CREATE_PURCHASE_ORDER", "purchase_orders", $po_id, $po_number);
      $ok = "Purchase order created.";
    }

    if ($action === 'edit') {
      $id = (int)($_POST['id'] ?? 0);
      $supplier_name = trim($_POST['supplier_name'] ?? '');
      $status = $_POST['status'] ?? 'Draft';
      $total_amount = (float)($_POST['total_amount'] ?? 0);
      $notes = trim($_POST['notes'] ?? '');
      if ($id <= 0 || $supplier_name === '') {
        throw new Exception("Supplier is required.");
      }
      if (!in_array($status, $statuses, true)) {
        throw new Exception("Invalid status.");
      }
      $stmt = $pdo->prepare("
        UPDATE purchase_orders
        SET supplier_name=?, status=?, total_amount=?, notes=?
        WHERE id=?
      ");
      $stmt->execute([$supplier_name, $status, $total_amount, $notes !== '' ? $notes : null, $id]);
      audit($pdo, $_SESSION['uid'] ?? null, "UPDATE_PURCHASE_ORDER", "purchase_orders", $id, $supplier_name);
      $ok = "Purchase order updated.";
    }

    if ($action === 'delete') {
      $id = (int)($_POST['id'] ?? 0);
      if ($id <= 0) {
        throw new Exception("Invalid purchase order.");
      }
      $linked=$pdo->prepare("SELECT COUNT(*) FROM inventory_batches WHERE purchase_order_id=?");$linked->execute([$id]);if((int)$linked->fetchColumn()>0)throw new Exception('Received purchase orders cannot be deleted.');
      $stmt = $pdo->prepare("DELETE FROM purchase_orders WHERE id=?");
      $stmt->execute([$id]);
      audit($pdo, $_SESSION['uid'] ?? null, "DELETE_PURCHASE_ORDER", "purchase_orders", $id, "delete");
      $ok = "Purchase order deleted.";
    }
  } catch (Exception $e) {
    $err = $e->getMessage();
  }
}

$q = trim($_GET['q'] ?? '');
$params = [];
$sql = "SELECT * FROM purchase_orders";
if ($q !== '') {
  $sql .= " WHERE po_number LIKE ? OR supplier_name LIKE ? OR status LIKE ?";
  $params[] = "%$q%";
  $params[] = "%$q%";
  $params[] = "%$q%";
}
$sql .= " ORDER BY created_at DESC, id DESC LIMIT 200";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

include "_header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Purchase Orders</h4>
  <form class="d-flex" method="get">
    <input class="form-control me-2" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search PO / supplier / status">
    <button class="btn btn-outline-primary">Search</button>
  </form>
</div>

<?php if($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<?php if($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

<?php
$status_classes = [
  'Draft' => 'po-status po-status-draft',
  'Ordered' => 'po-status po-status-ordered',
  'Received' => 'po-status po-status-received',
  'Cancelled' => 'po-status po-status-cancelled',
];
?>

<style>
  :root {
    --po-surface: #ffffff;
    --po-ink: #1b1b1b;
    --po-muted: #6c7077;
    --po-border: #e7e8ec;
    --po-accent: #0f766e;
    --po-row: #fbfbfd;
  }
  .po-table {
    border-collapse: separate;
    border-spacing: 0 10px;
    color: var(--po-ink);
  }
  .po-table thead th {
    background: linear-gradient(120deg, #eef9f7, #f3f5fb);
    color: #2a2f36;
    font-size: 0.75rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    border-bottom: 0;
  }
  .po-table tbody tr {
    background: var(--po-surface);
    box-shadow: 0 6px 18px rgba(19, 24, 32, 0.06);
  }
  .po-table tbody tr td {
    border-top: 1px solid var(--po-border);
    border-bottom: 1px solid var(--po-border);
    padding: 0.9rem 1rem;
    vertical-align: middle;
  }
  .po-table tbody tr td:first-child {
    border-left: 1px solid var(--po-border);
    border-top-left-radius: 12px;
    border-bottom-left-radius: 12px;
  }
  .po-table tbody tr td:last-child {
    border-right: 1px solid var(--po-border);
    border-top-right-radius: 12px;
    border-bottom-right-radius: 12px;
  }
  .po-number {
    font-weight: 700;
    letter-spacing: 0.02em;
  }
  .po-status {
    display: inline-flex;
    align-items: center;
    border-radius: 999px;
    padding: 0.25rem 0.65rem;
    font-size: 0.75rem;
    font-weight: 600;
    border: 1px solid transparent;
  }
  .po-status-draft { background: #f2f4f7; color: #4a4f55; border-color: #e2e5ea; }
  .po-status-ordered { background: #e9f7ef; color: #1f7a4b; border-color: #c9eed9; }
  .po-status-received { background: #e8f0ff; color: #2b4a9b; border-color: #c7d8ff; }
  .po-status-cancelled { background: #ffe9e9; color: #b42318; border-color: #ffd0d0; }
  .po-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    align-items: center;
  }
  .po-actions .btn-outline-primary {
    border-color: var(--po-accent);
    color: var(--po-accent);
  }
  .po-actions .btn-outline-primary:hover {
    background: var(--po-accent);
    color: #fff;
  }
  .po-actions .btn-outline-danger {
    border-color: #ff5e5e;
    color: #ff5e5e;
  }
  .po-actions .btn-outline-danger:hover {
    background: #ff5e5e;
    color: #fff;
  }
  .po-meta {
    color: var(--po-muted);
    font-size: 0.8rem;
  }
  @media (max-width: 768px) {
    .po-table {
      border-spacing: 0 12px;
    }
    .po-actions {
      width: 100%;
      justify-content: flex-start;
    }
  }
</style>

<div class="card shadow-sm mb-4">
  <div class="card-header">Add Purchase Order</div>
  <div class="card-body">
    <form method="post" class="row g-2">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
      <input type="hidden" name="action" value="add">
      <div class="col-md-3">
        <label class="form-label" for="po_number">PO number</label>
        <input class="form-control" id="po_number" name="po_number" placeholder="PO-0001" required>
      </div>
      <div class="col-md-4">
        <label class="form-label" for="supplier_name">Supplier</label>
        <input class="form-control" id="supplier_name" name="supplier_name" placeholder="Supplier name" required>
      </div>
      <div class="col-md-2">
        <label class="form-label" for="status">Status</label>
        <select class="form-select" id="status" name="status">
          <?php foreach ($statuses as $s): ?>
            <option value="<?= htmlspecialchars($s) ?>"><?= htmlspecialchars($s) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label" for="total_amount">Total</label>
        <input class="form-control" id="total_amount" name="total_amount" type="number" step="0.01" value="0">
      </div>
      <div class="col-md-12">
        <label class="form-label" for="notes">Notes (optional)</label>
        <input class="form-control" id="notes" name="notes" placeholder="Notes">
      </div>
      <div class="col-md-4">
        <button class="btn btn-primary">Create</button>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-header">Purchase Order List</div>
  <div class="table-responsive">
    <table class="table po-table mb-0">
      <thead>
        <tr>
          <th>PO #</th>
          <th>Supplier</th>
          <th>Status</th>
          <th>Total</th>
          <th>Created</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($rows as $r): ?>
          <tr>
            <td>
              <div class="po-number"><?= htmlspecialchars($r['po_number']) ?></div>
              <div class="po-meta">ID #<?= (int)$r['id'] ?></div>
            </td>
            <td><?= htmlspecialchars($r['supplier_name']) ?></td>
            <td>
              <span class="<?= $status_classes[$r['status']] ?? 'po-status po-status-draft' ?>">
                <?= htmlspecialchars($r['status']) ?>
              </span>
            </td>
            <td><?= number_format((float)$r['total_amount'],2) ?></td>
            <td><?= htmlspecialchars($r['created_at']) ?></td>
            <td>
              <div class="po-actions">
                <?php if($r['status']==='Ordered'): ?><a class="btn btn-sm btn-success" href="stockin.php?po_id=<?=(int)$r['id']?>"><i class="bi bi-box-arrow-in-down me-1"></i>Receive Stock</a><?php endif; ?>
                <button
                  type="button"
                  class="btn btn-sm btn-outline-primary"
                  data-bs-toggle="modal"
                  data-bs-target="#editPoModal"
                  data-id="<?= (int)$r['id'] ?>"
                  data-po_number="<?= htmlspecialchars($r['po_number'], ENT_QUOTES) ?>"
                  data-supplier_name="<?= htmlspecialchars($r['supplier_name'], ENT_QUOTES) ?>"
                  data-status="<?= htmlspecialchars($r['status'], ENT_QUOTES) ?>"
                  data-total_amount="<?= htmlspecialchars((string)$r['total_amount'], ENT_QUOTES) ?>"
                  data-notes="<?= htmlspecialchars($r['notes'] ?? '', ENT_QUOTES) ?>"
                >Edit</button>
                <button
                  type="button"
                  class="btn btn-sm btn-outline-danger"
                  data-bs-toggle="modal"
                  data-bs-target="#deletePoModal"
                  data-id="<?= (int)$r['id'] ?>"
                  data-po_number="<?= htmlspecialchars($r['po_number'], ENT_QUOTES) ?>"
                >Delete</button>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="editPoModal" tabindex="-1" aria-labelledby="editPoModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="editPoModalLabel">Edit Purchase Order</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
          <input type="hidden" name="action" value="edit">
          <input type="hidden" name="id" id="edit_po_id">
          <div class="row g-2">
            <div class="col-md-4">
              <label class="form-label" for="edit_po_number">PO number</label>
              <input class="form-control" id="edit_po_number" readonly>
            </div>
            <div class="col-md-8">
              <label class="form-label" for="edit_supplier_name">Supplier</label>
              <input class="form-control" id="edit_supplier_name" name="supplier_name" required>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="edit_status">Status</label>
              <select class="form-select" id="edit_status" name="status">
                <?php foreach ($statuses as $s): ?>
                  <option value="<?= htmlspecialchars($s) ?>"><?= htmlspecialchars($s) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="edit_total_amount">Total</label>
              <input class="form-control" id="edit_total_amount" name="total_amount" type="number" step="0.01">
            </div>
            <div class="col-md-12">
              <label class="form-label" for="edit_notes">Notes</label>
              <input class="form-control" id="edit_notes" name="notes">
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

<div class="modal fade" id="deletePoModal" tabindex="-1" aria-labelledby="deletePoModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="deletePoModalLabel">Delete Purchase Order</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" id="delete_po_id">
          <p class="mb-0">Delete <strong id="delete_po_number"></strong>? This cannot be undone.</p>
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
    var editModal = document.getElementById('editPoModal');
    if (editModal) {
      editModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        if (!button) return;
        document.getElementById('edit_po_id').value = button.getAttribute('data-id') || '';
        document.getElementById('edit_po_number').value = button.getAttribute('data-po_number') || '';
        document.getElementById('edit_supplier_name').value = button.getAttribute('data-supplier_name') || '';
        document.getElementById('edit_status').value = button.getAttribute('data-status') || 'Draft';
        document.getElementById('edit_total_amount').value = button.getAttribute('data-total_amount') || '0';
        document.getElementById('edit_notes').value = button.getAttribute('data-notes') || '';
      });
    }

    var deleteModal = document.getElementById('deletePoModal');
    if (deleteModal) {
      deleteModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        if (!button) return;
        document.getElementById('delete_po_id').value = button.getAttribute('data-id') || '';
        document.getElementById('delete_po_number').textContent = button.getAttribute('data-po_number') || 'this PO';
      });
    }
  })();
</script>

<?php include "_footer.php"; ?>
