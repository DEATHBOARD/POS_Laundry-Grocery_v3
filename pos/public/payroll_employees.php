<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/payroll.php');
require_login();

$is_admin = payroll_is_admin();
$missing = payroll_missing_tables($pdo, ['payroll_employee_rates', 'users', 'roles']);

$err = null;
$ok = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  if (!$is_admin) {
    $err = "View-only access.";
  } else {
    $user_id = (int)($_POST['user_id'] ?? 0);
    $base_rate = (float)($_POST['base_rate'] ?? 0);
    $rate_type = strtoupper(trim((string)($_POST['rate_type'] ?? 'MONTHLY')));
    $allowed = ['MONTHLY','DAILY','HOURLY'];
    if ($user_id <= 0) {
      $err = "Invalid employee.";
    } elseif (!in_array($rate_type, $allowed, true)) {
      $err = "Invalid rate type.";
    } else {
      $stmt = $pdo->prepare("
        INSERT INTO payroll_employee_rates (user_id, base_rate, rate_type)
        VALUES (?,?,?)
        ON DUPLICATE KEY UPDATE base_rate=VALUES(base_rate), rate_type=VALUES(rate_type)
      ");
      $stmt->execute([$user_id, $base_rate, $rate_type]);
      $ok = "Rate saved.";
    }
  }
}

$employees = [];
if (!$missing) {
  $sql = "
    SELECT u.id, u.full_name, u.username, r.role_name, u.is_active,
      pr.base_rate, pr.rate_type
    FROM users u
    JOIN roles r ON r.id = u.role_id
    LEFT JOIN payroll_employee_rates pr ON pr.user_id = u.id
    WHERE u.is_active = 1
  ";
  $params = [];
  if (!$is_admin) {
    $sql .= " AND u.id = ?";
    $params[] = (int)($_SESSION['uid'] ?? 0);
  }
  $sql .= " ORDER BY u.full_name ASC";
  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  $employees = $stmt->fetchAll();
}

include "_header.php";
?>
<h4 class="mb-3">Payroll - Employee List</h4>

<?php if($missing): ?>
  <div class="alert alert-warning">
    Payroll tables are missing: <?= htmlspecialchars(implode(', ', $missing)) ?>.
    Import `pos/install/payroll_schema.sql`.
  </div>
<?php endif; ?>
<?php if($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<?php if($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

<div class="card shadow-sm">
  <div class="card-header">Employees</div>
  <div class="table-responsive">
    <table class="table table-sm mb-0">
      <thead>
        <tr>
          <th>Name</th>
          <th>Username</th>
          <th>Role</th>
          <th>Rate Type</th>
          <th>Base Rate</th>
          <?php if($is_admin): ?><th>Action</th><?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php if(!$employees): ?>
          <tr><td colspan="<?= $is_admin ? 6 : 5 ?>" class="text-muted p-3">No employees found.</td></tr>
        <?php endif; ?>
        <?php foreach($employees as $e): ?>
          <?php $form_id = 'rate-form-' . (int)$e['id']; ?>
          <tr>
            <td><?= htmlspecialchars($e['full_name']) ?></td>
            <td><?= htmlspecialchars($e['username']) ?></td>
            <td><?= htmlspecialchars($e['role_name']) ?></td>
            <td>
              <?php if($is_admin): ?>
                <?php $rate = strtoupper((string)($e['rate_type'] ?? 'MONTHLY')); ?>
                <select class="form-select form-select-sm" name="rate_type" form="<?= htmlspecialchars($form_id) ?>">
                  <?php foreach (['MONTHLY','DAILY','HOURLY'] as $opt): ?>
                    <option value="<?= $opt ?>"<?= $rate === $opt ? ' selected' : '' ?>><?= $opt ?></option>
                  <?php endforeach; ?>
                </select>
              <?php else: ?>
                <?= htmlspecialchars(strtoupper((string)($e['rate_type'] ?? 'MONTHLY'))) ?>
              <?php endif; ?>
            </td>
            <td>
              <?php if($is_admin): ?>
                <input class="form-control form-control-sm" name="base_rate" form="<?= htmlspecialchars($form_id) ?>" type="number" step="0.01" value="<?= number_format((float)($e['base_rate'] ?? 0),2,'.','') ?>">
              <?php else: ?>
                <?= number_format((float)($e['base_rate'] ?? 0),2) ?>
              <?php endif; ?>
            </td>
            <?php if($is_admin): ?>
              <td>
                <form method="post" id="<?= htmlspecialchars($form_id) ?>" class="d-inline">
                  <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
                  <input type="hidden" name="user_id" value="<?= (int)$e['id'] ?>">
                </form>
                <button class="btn btn-sm btn-primary" form="<?= htmlspecialchars($form_id) ?>">Save</button>
              </td>
            <?php endif; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include "_footer.php"; ?>
