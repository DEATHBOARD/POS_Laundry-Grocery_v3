<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/payroll.php');
require_login();

$is_admin = payroll_is_admin();
$missing = payroll_missing_tables($pdo, ['payroll_deductions', 'users']);
$err = null;
$ok = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  if (!$is_admin) {
    $err = "View-only access.";
  } else {
    $user_id = (int)($_POST['user_id'] ?? 0);
    $name = trim((string)($_POST['deduction_name'] ?? ''));
    $amount = (float)($_POST['amount'] ?? 0);
    $is_statutory = (int)($_POST['is_statutory'] ?? 0);
    if ($user_id <= 0 || $name === '') {
      $err = "Employee and deduction name are required.";
    } else {
      $stmt = $pdo->prepare("
        INSERT INTO payroll_deductions(user_id, deduction_name, amount, is_statutory, is_active)
        VALUES (?,?,?,?,1)
      ");
      $stmt->execute([$user_id, $name, $amount, $is_statutory ? 1 : 0]);
      $ok = "Deduction added.";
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
    SELECT d.*, u.full_name
    FROM payroll_deductions d
    JOIN users u ON u.id = d.user_id
  ";
  $params = [];
  if (!$is_admin) {
    $sql .= " WHERE d.user_id = ?";
    $params[] = (int)($_SESSION['uid'] ?? 0);
  }
  $sql .= " ORDER BY d.created_at DESC";
  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  $rows = $stmt->fetchAll();
}

include "_header.php";
?>
<h4 class="mb-3">Payroll - Deductions</h4>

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
    <div class="card-header">Add Deduction</div>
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
          <label class="form-label">Deduction name</label>
          <input class="form-control" name="deduction_name" required>
        </div>
        <div class="col-md-2">
          <label class="form-label">Amount</label>
          <input class="form-control" name="amount" type="number" step="0.01" value="0">
        </div>
        <div class="col-md-2">
          <label class="form-label">Statutory</label>
          <select class="form-select" name="is_statutory">
            <option value="0">No</option>
            <option value="1">Yes</option>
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
  <div class="card-header">Deduction List</div>
  <div class="table-responsive">
    <table class="table table-sm mb-0">
      <thead>
        <tr>
          <th>Employee</th>
          <th>Deduction</th>
          <th>Amount</th>
          <th>Statutory</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if(!$rows): ?>
          <tr><td colspan="5" class="text-muted p-3">No deductions found.</td></tr>
        <?php endif; ?>
        <?php foreach($rows as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['full_name']) ?></td>
            <td><?= htmlspecialchars($r['deduction_name']) ?></td>
            <td><?= number_format((float)$r['amount'],2) ?></td>
            <td><?= (int)$r['is_statutory'] === 1 ? 'Yes' : 'No' ?></td>
            <td><?= (int)$r['is_active'] === 1 ? 'Active' : 'Inactive' ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include "_footer.php"; ?>
