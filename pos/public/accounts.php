<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/audit.php');
require_role(['admin']);

$err = null;
$ok = null;

$roles = $pdo->query("SELECT id, role_name FROM roles ORDER BY role_name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $action = $_POST['action'] ?? '';
  try {
    if ($action === 'add') {
      $username = trim($_POST['username'] ?? '');
      $full_name = trim($_POST['full_name'] ?? '');
      $contact_number = trim($_POST['contact_number'] ?? '');
      $address = trim($_POST['address'] ?? '');
      $password = (string)($_POST['password'] ?? '');
      $role_id = (int)($_POST['role_id'] ?? 0);
      $is_active = isset($_POST['is_active']) ? 1 : 0;

      if ($username === '' || $full_name === '' || $password === '' || $role_id <= 0) {
        throw new Exception("All fields are required.");
      }

      $exists = $pdo->prepare("SELECT id FROM users WHERE username=? LIMIT 1");
      $exists->execute([$username]);
      if ($exists->fetch()) {
        throw new Exception("Username already exists.");
      }

      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $pdo->prepare("INSERT INTO users(username, full_name, contact_number, address, password_hash, role_id, is_active) VALUES (?,?,?,?,?,?,?)");
      $stmt->execute([$username, $full_name, $contact_number, $address, $hash, $role_id, $is_active]);
      $uid = (int)$pdo->lastInsertId();
      audit($pdo, $_SESSION['uid'], "CREATE_USER", "users", $uid, $username);
      $ok = "Account created.";
    }

    if ($action === 'edit') {
      $id = (int)($_POST['id'] ?? 0);
      $full_name = trim($_POST['full_name'] ?? '');
      $contact_number = trim($_POST['contact_number'] ?? '');
      $address = trim($_POST['address'] ?? '');
      $password = (string)($_POST['password'] ?? '');
      $role_id = (int)($_POST['role_id'] ?? 0);
      $is_active = isset($_POST['is_active']) ? 1 : 0;

      if ($id <= 0 || $full_name === '' || $role_id <= 0) {
        throw new Exception("Full name and role are required.");
      }

      $params = [$full_name, $contact_number, $address, $role_id, $is_active, $id];
      $sql = "UPDATE users SET full_name=?, contact_number=?, address=?, role_id=?, is_active=?";
      if ($password !== '') {
        $sql .= ", password_hash=?";
        $params = [$full_name, $contact_number, $address, $role_id, $is_active, password_hash($password, PASSWORD_DEFAULT), $id];
      }
      $sql .= " WHERE id=?";

      $stmt = $pdo->prepare($sql);
      $stmt->execute($params);
      audit($pdo, $_SESSION['uid'], "UPDATE_USER", "users", $id, $full_name);
      $ok = "Account updated.";
    }

    if ($action === 'delete') {
      $id = (int)($_POST['id'] ?? 0);
      if ($id <= 0) {
        throw new Exception("Invalid account.");
      }
      if ($id === (int)($_SESSION['uid'] ?? 0)) {
        throw new Exception("You cannot delete your own account.");
      }
      $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
      $stmt->execute([$id]);
      audit($pdo, $_SESSION['uid'], "DELETE_USER", "users", $id, "delete");
      $ok = "Account deleted.";
    }
  } catch (Exception $e) {
    $err = $e->getMessage();
  }
}

$users = $pdo->query("
  SELECT u.*, r.role_name
  FROM users u
  JOIN roles r ON r.id=u.role_id
  ORDER BY u.username ASC
")->fetchAll();

include "_header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Accounts</h4>
</div>

<?php if($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<?php if($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

<style>
  .account-status {
    display: inline-flex;
    align-items: center;
    border-radius: 999px;
    padding: 0.25rem 0.65rem;
    font-size: 0.75rem;
    font-weight: 600;
  }
  .account-status-active {
    background: #e9f7ef;
    color: #1f7a4b;
    border: 1px solid #c9eed9;
  }
  .account-status-inactive {
    background: #ffe9e9;
    color: #b42318;
    border: 1px solid #ffd0d0;
  }
  .account-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    align-items: center;
  }
</style>

<div class="card shadow-sm mb-4">
  <div class="card-header">Add Account</div>
  <div class="card-body">
    <form method="post" class="row g-2">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
      <input type="hidden" name="action" value="add">
      <div class="col-md-3">
        <label class="form-label" for="add_username">Username</label>
        <input class="form-control" id="add_username" name="username" required>
      </div>
      <div class="col-md-3">
        <label class="form-label" for="add_full_name">Full name</label>
        <input class="form-control" id="add_full_name" name="full_name" required>
      </div>
      <div class="col-md-3">
        <label class="form-label" for="add_contact_number">Contact no.</label>
        <input class="form-control" id="add_contact_number" name="contact_number">
      </div>
      <div class="col-md-4">
        <label class="form-label" for="add_address">Address</label>
        <input class="form-control" id="add_address" name="address">
      </div>
      <div class="col-md-3">
        <label class="form-label" for="add_password">Password</label>
        <input class="form-control" id="add_password" name="password" type="password" required>
      </div>
      <div class="col-md-2">
        <label class="form-label" for="add_role">Role</label>
        <select class="form-select" id="add_role" name="role_id" required>
          <option value="">Select role</option>
          <?php foreach($roles as $r): ?>
            <option value="<?= (int)$r['id'] ?>"><?= htmlspecialchars($r['role_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-1 d-flex align-items-end">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_active" id="add_active" checked>
          <label class="form-check-label" for="add_active">Active</label>
        </div>
      </div>
      <div class="col-12">
        <button class="btn btn-primary">Create</button>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-header">Account List</div>
  <div class="table-responsive">
    <table class="table table-sm table-striped mb-0">
      <thead>
        <tr>
          <th>Username</th>
          <th>Full name</th>
          <th>Contact no.</th>
          <th>Address</th>
          <th>Role</th>
          <th>Status</th>
          <th>Last login</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($users as $u): ?>
          <tr>
            <td><?= htmlspecialchars($u['username']) ?></td>
            <td><?= htmlspecialchars($u['full_name']) ?></td>
            <td><?= htmlspecialchars($u['contact_number'] ?? '-') ?></td>
            <td><?= htmlspecialchars($u['address'] ?? '-') ?></td>
            <td><?= htmlspecialchars($u['role_name']) ?></td>
            <td>
              <span class="account-status <?= (int)$u['is_active'] === 1 ? 'account-status-active' : 'account-status-inactive' ?>">
                <?= (int)$u['is_active'] === 1 ? 'Active' : 'Inactive' ?>
              </span>
            </td>
            <td><?= htmlspecialchars($u['last_login'] ?? '-') ?></td>
            <td>
              <div class="account-actions">
                <button
                  type="button"
                  class="btn btn-sm btn-outline-primary"
                  data-bs-toggle="modal"
                  data-bs-target="#editAccountModal"
                  data-id="<?= (int)$u['id'] ?>"
                  data-username="<?= htmlspecialchars($u['username'], ENT_QUOTES) ?>"
                  data-full_name="<?= htmlspecialchars($u['full_name'], ENT_QUOTES) ?>"
                  data-contact_number="<?= htmlspecialchars($u['contact_number'] ?? '', ENT_QUOTES) ?>"
                  data-address="<?= htmlspecialchars($u['address'] ?? '', ENT_QUOTES) ?>"
                  data-role_id="<?= (int)$u['role_id'] ?>"
                  data-is_active="<?= (int)$u['is_active'] ?>"
                >Edit</button>
                <button
                  type="button"
                  class="btn btn-sm btn-outline-danger"
                  data-bs-toggle="modal"
                  data-bs-target="#deleteAccountModal"
                  data-id="<?= (int)$u['id'] ?>"
                  data-username="<?= htmlspecialchars($u['username'], ENT_QUOTES) ?>"
                >Delete</button>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="editAccountModal" tabindex="-1" aria-labelledby="editAccountModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="editAccountModalLabel">Edit Account</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
          <input type="hidden" name="action" value="edit">
          <input type="hidden" name="id" id="edit_account_id">
          <div class="row g-2">
            <div class="col-md-4">
              <label class="form-label" for="edit_username">Username</label>
              <input class="form-control" id="edit_username" readonly>
            </div>
            <div class="col-md-8">
              <label class="form-label" for="edit_full_name">Full name</label>
              <input class="form-control" id="edit_full_name" name="full_name" required>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="edit_contact_number">Contact no.</label>
              <input class="form-control" id="edit_contact_number" name="contact_number">
            </div>
            <div class="col-md-8">
              <label class="form-label" for="edit_address">Address</label>
              <input class="form-control" id="edit_address" name="address">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="edit_role_id">Role</label>
              <select class="form-select" id="edit_role_id" name="role_id" required>
                <?php foreach($roles as $r): ?>
                  <option value="<?= (int)$r['id'] ?>"><?= htmlspecialchars($r['role_name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="edit_password">New password</label>
              <input class="form-control" id="edit_password" name="password" type="password" placeholder="Leave blank to keep">
            </div>
            <div class="col-md-4 d-flex align-items-end">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_active" id="edit_is_active">
                <label class="form-check-label" for="edit_is_active">Active</label>
              </div>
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

<div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="deleteAccountModalLabel">Delete Account</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" id="delete_account_id">
          <p class="mb-0">Delete <strong id="delete_account_username"></strong>? This cannot be undone.</p>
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
    var editModal = document.getElementById('editAccountModal');
    if (editModal) {
      editModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        if (!button) return;
        document.getElementById('edit_account_id').value = button.getAttribute('data-id') || '';
        document.getElementById('edit_username').value = button.getAttribute('data-username') || '';
        document.getElementById('edit_full_name').value = button.getAttribute('data-full_name') || '';
        document.getElementById('edit_contact_number').value = button.getAttribute('data-contact_number') || '';
        document.getElementById('edit_address').value = button.getAttribute('data-address') || '';
        document.getElementById('edit_role_id').value = button.getAttribute('data-role_id') || '';
        document.getElementById('edit_is_active').checked = button.getAttribute('data-is_active') === '1';
        document.getElementById('edit_password').value = '';
      });
    }

    var deleteModal = document.getElementById('deleteAccountModal');
    if (deleteModal) {
      deleteModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        if (!button) return;
        document.getElementById('delete_account_id').value = button.getAttribute('data-id') || '';
        document.getElementById('delete_account_username').textContent = button.getAttribute('data-username') || 'this account';
      });
    }
  })();
</script>

<?php include "_footer.php"; ?>
