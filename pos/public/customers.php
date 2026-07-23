<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/audit.php');
require_once(__DIR__ . '/../lib/commerce.php');
require_role(['admin','cashier','inventory','pharmacist']);
ensure_commerce_schema($pdo);

$err = null;
$ok = null;

$pdo->exec("
  CREATE TABLE IF NOT EXISTS customers (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    full_name VARCHAR(150) NOT NULL,
    phone VARCHAR(50) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    birthdate DATE DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_customer_name (full_name)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $action = $_POST['action'] ?? '';
  try {
    if ($action === 'add') {
      $full_name = trim($_POST['full_name'] ?? '');
      $phone = trim($_POST['phone'] ?? '');
      $address = trim($_POST['address'] ?? '');
      $birthdate = trim($_POST['birthdate'] ?? '');
      if ($full_name === '') {
        throw new Exception("Customer name is required.");
      }
      $dup = $pdo->prepare("SELECT id FROM customers WHERE full_name = ? AND COALESCE(phone,'') = ? LIMIT 1");
      $dup->execute([$full_name, $phone]);
      if ($dup->fetchColumn()) {
        throw new Exception("Customer already exists.");
      }
      $stmt = $pdo->prepare("
        INSERT INTO customers(full_name, phone, address, birthdate)
        VALUES (?,?,?,?)
      ");
      $stmt->execute([
        $full_name,
        $phone !== '' ? $phone : null,
        $address !== '' ? $address : null,
        $birthdate !== '' ? $birthdate : null
      ]);
      $cid = (int)$pdo->lastInsertId();
      audit($pdo, $_SESSION['uid'] ?? null, "CREATE_CUSTOMER", "customers", $cid, $full_name);
      $ok = "Customer added.";
    }

    if ($action === 'edit') {
      $id = (int)($_POST['id'] ?? 0);
      $full_name = trim($_POST['full_name'] ?? '');
      $phone = trim($_POST['phone'] ?? '');
      $address = trim($_POST['address'] ?? '');
      $birthdate = trim($_POST['birthdate'] ?? '');
      if ($id <= 0 || $full_name === '') {
        throw new Exception("Customer name is required.");
      }
      $dup = $pdo->prepare("SELECT id FROM customers WHERE full_name = ? AND COALESCE(phone,'') = ? AND id <> ? LIMIT 1");
      $dup->execute([$full_name, $phone, $id]);
      if ($dup->fetchColumn()) {
        throw new Exception("Customer already exists.");
      }
      $stmt = $pdo->prepare("
        UPDATE customers
        SET full_name = ?, phone = ?, address = ?, birthdate = ?, customer_type=?, credit_limit=?, price_level=?
        WHERE id = ?
      ");
      $stmt->execute([
        $full_name,
        $phone !== '' ? $phone : null,
        $address !== '' ? $address : null,
        $birthdate !== '' ? $birthdate : null,
        $id
      ]);
      audit($pdo, $_SESSION['uid'] ?? null, "UPDATE_CUSTOMER", "customers", $id, $full_name);
      $ok = "Customer updated.";
    }

    if ($action === 'delete') {
      $id = (int)($_POST['id'] ?? 0);
      if ($id <= 0) {
        throw new Exception("Invalid customer.");
      }
      $stmt = $pdo->prepare("DELETE FROM customers WHERE id = ?");
      $stmt->execute([$id]);
      audit($pdo, $_SESSION['uid'] ?? null, "DELETE_CUSTOMER", "customers", $id, "delete");
      $ok = "Customer deleted.";
    }
  } catch (Exception $e) {
    $err = $e->getMessage();
  }
}

$q = trim($_GET['q'] ?? '');
$params = [];
$sql = "SELECT id, full_name, phone, address, birthdate, customer_type, credit_limit, outstanding_balance, price_level, loyalty_points, created_at FROM customers";
if ($q !== '') {
  $sql .= " WHERE full_name LIKE ? OR phone LIKE ? OR address LIKE ?";
  $params[] = "%$q%";
  $params[] = "%$q%";
  $params[] = "%$q%";
}
$sql .= " ORDER BY full_name ASC, id DESC LIMIT 300";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

include "_header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Customers</h4>
  <form class="d-flex" method="get">
    <input class="form-control me-2" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search name / phone / address">
    <button class="btn btn-outline-primary">Search</button>
  </form>
</div>

<?php if($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<?php if($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

<div class="card shadow-sm mb-4">
  <div class="card-header">Add Customer</div>
  <div class="card-body">
    <form method="post" class="row g-2">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
      <input type="hidden" name="action" value="add">
      <div class="col-md-4">
        <label class="form-label" for="full_name">Full name</label>
        <input class="form-control" id="full_name" name="full_name" required>
      </div>
      <div class="col-md-3">
        <label class="form-label" for="phone">Phone</label>
        <input class="form-control" id="phone" name="phone">
      </div>
      <div class="col-md-2">
        <label class="form-label" for="birthdate">Birthdate</label>
        <input class="form-control" id="birthdate" name="birthdate" type="date">
      </div>
      <div class="col-md-3">
        <label class="form-label" for="address">Address</label>
        <input class="form-control" id="address" name="address">
      </div>
      <div class="col-12">
        <button class="btn btn-primary">Add Customer</button>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-header">Customer List</div>
  <div class="table-responsive">
    <table class="table table-sm table-striped mb-0">
      <thead>
        <tr>
          <th>Name</th>
          <th>Type / Price</th><th>Phone</th>
          <th>Birthdate</th>
          <th>Address</th>
          <th>Balance / Limit</th><th>Points</th><th>Created</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if(!$rows): ?>
          <tr><td colspan="9" class="text-muted p-3">No customers found.</td></tr>
        <?php endif; ?>
        <?php foreach($rows as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['full_name']) ?></td>
            <td><?= htmlspecialchars(str_replace('_',' ', $r['customer_type'])) ?><div class="small text-muted"><?= htmlspecialchars($r['price_level']) ?></div></td><td><?= htmlspecialchars($r['phone'] ?? '-') ?></td>
            <td><?= htmlspecialchars($r['birthdate'] ?? '-') ?></td>
            <td><?= htmlspecialchars($r['address'] ?? '-') ?></td>
            <td><?= number_format((float)$r['outstanding_balance'],2) ?> / <?= number_format((float)$r['credit_limit'],2) ?></td><td><?= number_format((float)$r['loyalty_points'],2) ?></td><td><?= htmlspecialchars($r['created_at']) ?></td>
            <td class="text-nowrap">
              <button
                type="button"
                class="btn btn-sm btn-outline-primary"
                data-bs-toggle="modal"
                data-bs-target="#editCustomerModal"
                data-id="<?= (int)$r['id'] ?>"
                data-name="<?= htmlspecialchars($r['full_name'], ENT_QUOTES) ?>"
                data-phone="<?= htmlspecialchars($r['phone'] ?? '', ENT_QUOTES) ?>"
                data-birthdate="<?= htmlspecialchars($r['birthdate'] ?? '', ENT_QUOTES) ?>"
                data-address="<?= htmlspecialchars($r['address'] ?? '', ENT_QUOTES) ?>"
                data-customer_type="<?= htmlspecialchars($r['customer_type'], ENT_QUOTES) ?>"
                data-price_level="<?= htmlspecialchars($r['price_level'], ENT_QUOTES) ?>"
                data-credit_limit="<?= htmlspecialchars((string)$r['credit_limit'], ENT_QUOTES) ?>"
              >Edit</button>
              <button
                type="button"
                class="btn btn-sm btn-outline-danger"
                data-bs-toggle="modal"
                data-bs-target="#deleteCustomerModal"
                data-id="<?= (int)$r['id'] ?>"
                data-name="<?= htmlspecialchars($r['full_name'], ENT_QUOTES) ?>"
              >Delete</button>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="editCustomerModal" tabindex="-1" aria-labelledby="editCustomerModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="editCustomerModalLabel">Edit Customer</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
          <input type="hidden" name="action" value="edit">
          <input type="hidden" name="id" id="edit_customer_id">
          <div class="mb-2">
            <label class="form-label" for="edit_customer_name">Full name</label>
            <input class="form-control" id="edit_customer_name" name="full_name" required>
          </div>
          <div class="mb-2">
            <label class="form-label" for="edit_customer_phone">Phone</label>
            <input class="form-control" id="edit_customer_phone" name="phone">
          </div>
          <div class="mb-2">
            <label class="form-label" for="edit_customer_birthdate">Birthdate</label>
            <input class="form-control" id="edit_customer_birthdate" name="birthdate" type="date">
          </div>
          <div class="mb-2">
            <label class="form-label" for="edit_customer_address">Address</label>
            <input class="form-control" id="edit_customer_address" name="address">
          </div>
          <div class="mb-2"><label class="form-label">Customer type</label><select class="form-select" id="edit_customer_type" name="customer_type"><option value="WALK_IN">Walk-in retail</option><option value="WHOLESALE">Wholesale</option><option value="RESELLER">Reseller</option><option value="SARI_SARI">Sari-sari store</option><option value="RESTAURANT">Restaurant / canteen</option><option value="SPECIAL">Special account</option></select></div>
          <div class="mb-2"><label class="form-label">Price level</label><select class="form-select" id="edit_price_level" name="price_level"><option value="AUTO">Automatic</option><option value="RETAIL">Retail</option><option value="WHOLESALE">Wholesale</option><option value="SPECIAL">Special</option></select></div>
          <div class="mb-2"><label class="form-label">Credit limit</label><input class="form-control" id="edit_credit_limit" name="credit_limit" type="number" min="0" step="0.01"></div>        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="deleteCustomerModal" tabindex="-1" aria-labelledby="deleteCustomerModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="deleteCustomerModalLabel">Delete Customer</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" id="delete_customer_id">
          <p class="mb-0">Delete <strong id="delete_customer_name"></strong>? This cannot be undone.</p>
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
  document.addEventListener('DOMContentLoaded', function () {
    var editModal = document.getElementById('editCustomerModal');
    if (editModal) {
      editModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        if (!button) return;
        document.getElementById('edit_customer_id').value = button.getAttribute('data-id') || '';
        document.getElementById('edit_customer_name').value = button.getAttribute('data-name') || '';
        document.getElementById('edit_customer_phone').value = button.getAttribute('data-phone') || '';
        document.getElementById('edit_customer_birthdate').value = button.getAttribute('data-birthdate') || '';
        document.getElementById('edit_customer_address').value = button.getAttribute('data-address') || '';
        document.getElementById('edit_customer_type').value=button.getAttribute('data-customer_type')||'WALK_IN';
        document.getElementById('edit_price_level').value=button.getAttribute('data-price_level')||'AUTO';
        document.getElementById('edit_credit_limit').value=button.getAttribute('data-credit_limit')||'0';
      });
    }

    var deleteModal = document.getElementById('deleteCustomerModal');
    if (deleteModal) {
      deleteModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        if (!button) return;
        document.getElementById('delete_customer_id').value = button.getAttribute('data-id') || '';
        document.getElementById('delete_customer_name').textContent = button.getAttribute('data-name') || '';
      });
    }
  });
</script>

<?php include "_footer.php"; ?>
