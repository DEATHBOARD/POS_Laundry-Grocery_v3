<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/payroll.php');
require_login();

$is_admin = payroll_is_admin();
$missing = payroll_missing_tables($pdo, ['payroll_allowances', 'users']);
$err = null;
$ok = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  if (!$is_admin) {
    $err = "View-only access.";
  } else {
    $user_id = (int)($_POST['user_id'] ?? 0);
    $name = trim((string)($_POST['allowance_name'] ?? ''));
    $amount = (float)($_POST['amount'] ?? 0);
    $is_taxable = (int)($_POST['is_taxable'] ?? 0);
    if ($user_id <= 0 || $name === '') {
      $err = "Employee and allowance name are required.";
    } else {
      $stmt = $pdo->prepare("
        INSERT INTO payroll_allowances(user_id, allowance_name, amount, is_taxable, is_active)
        VALUES (?,?,?,?,1)
      ");
      $stmt->execute([$user_id, $name, $amount, $is_taxable ? 1 : 0]);
      $ok = "Allowance added.";
    }
  }
}

$employees = [];
if (!$missing && $is_admin) {
  $employees = $pdo->query("SELECT id, full_name FROM users WHERE is_active=1 ORDER BY full_name")->fetchAll();
}

$rows = [];
if (!$missing) {
  $sql = "
    SELECT a.*, u.full_name
    FROM payroll_allowances a
    JOIN users u ON u.id = a.user_id
  ";
  $params = [];
  if (!$is_admin) {
    $sql .= " WHERE a.user_id = ?";
    $params[] = (int)($_SESSION['uid'] ?? 0);
  }
  $sql .= " ORDER BY a.created_at DESC";
  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  $rows = $stmt->fetchAll();
}

include "_header.php";
?>
<h4 class="mb-3">Payroll - Allowances</h4>

<?php if($missing): ?>
  <div class="alert alert-warning">
    Payroll tables are missing: <?= htmlspecialchars(implode(', ', $missing)) ?>.
    Import `pos/install/payroll_schema.sql`.
  </div>
<?php endif; ?>
<?php if($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<?php if($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

<?php if($is_admin): ?>
  <div class="card shadow-sm mb-3">
    <div class="card-header">Add Allowance</div>
    <div class="card-body">
      <form method="post" class="row g-2">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
        <div class="col-md-4">
          <label class="form-label">Employee</label>
          <select class="form-select" name="user_id" required>
            <option value="">Select employee</option>
            <?php foreach($employees as $e): ?>
              <option value="<?= (int)$e['id'] ?>"><?= htmlspecialchars($e['full_name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Allowance name</label>
          <input class="form-control" name="allowance_name" required>
        </div>
        <div class="col-md-2">
          <label class="form-label">Amount</label>
          <input class="form-control" name="amount" type="number" step="0.01" value="0">
        </div>
        <div class="col-md-2">
          <label class="form-label">Taxable</label>
          <select class="form-select" name="is_taxable">
            <option value="1">Yes</option>
            <option value="0">No</option>
          </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
          <button class="btn btn-primary w-100">Save</button>
        </div>
      </form>
    </div>
  </div>
<?php else: ?>
  <div class="alert alert-info">You have view-only access.</div>
<?php endif; ?>

<div class="card shadow-sm">
  <div class="card-header">Allowance List</div>
  <div class="table-responsive">
    <table class="table table-sm mb-0">
      <thead>
        <tr>
          <th>Employee</th>
          <th>Allowance</th>
          <th>Amount</th>
          <th>Taxable</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if(!$rows): ?>
          <tr><td colspan="5" class="text-muted p-3">No allowances found.</td></tr>
        <?php endif; ?>
        <?php foreach($rows as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['full_name']) ?></td>
            <td><?= htmlspecialchars($r['allowance_name']) ?></td>
            <td><?= number_format((float)$r['amount'],2) ?></td>
            <td><?= (int)$r['is_taxable'] === 1 ? 'Yes' : 'No' ?></td>
            <td><?= (int)$r['is_active'] === 1 ? 'Active' : 'Inactive' ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include "_footer.php"; ?>
