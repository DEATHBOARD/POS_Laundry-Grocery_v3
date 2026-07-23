<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/payroll.php');
require_login();

$is_admin = payroll_is_admin();
$missing = payroll_missing_tables($pdo, ['payroll_time_entries', 'users']);
$err = null;
$ok = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  if (!$is_admin) {
    $err = "View-only access.";
  } else {
    $user_id = (int)($_POST['user_id'] ?? 0);
    $work_date = $_POST['work_date'] ?? '';
    $hours = (float)($_POST['hours_worked'] ?? 0);
    $ot = (float)($_POST['ot_hours'] ?? 0);
    $notes = trim((string)($_POST['notes'] ?? ''));
    if ($user_id <= 0 || $work_date === '') {
      $err = "Employee and work date are required.";
    } else {
      $stmt = $pdo->prepare("
        INSERT INTO payroll_time_entries(user_id, work_date, hours_worked, ot_hours, notes)
        VALUES (?,?,?,?,?)
      ");
      $stmt->execute([$user_id, $work_date, $hours, $ot, $notes !== '' ? $notes : null]);
      $ok = "Attendance logged.";
    }
  }
}

$employees = [];
if (!$missing && $is_admin) {
  $employees = $pdo->query("SELECT id, full_name FROM users WHERE is_active=1 ORDER BY full_name")->fetchAll();
}

$entries = [];
if (!$missing) {
  $sql = "
    SELECT t.*, u.full_name
    FROM payroll_time_entries t
    JOIN users u ON u.id = t.user_id
  ";
  $params = [];
  if (!$is_admin) {
    $sql .= " WHERE t.user_id = ?";
    $params[] = (int)($_SESSION['uid'] ?? 0);
  }
  $sql .= " ORDER BY t.work_date DESC, t.id DESC";
  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  $entries = $stmt->fetchAll();
}

include "_header.php";
?>
<h4 class="mb-3">Payroll - Time & Attendance</h4>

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
    <div class="card-header">Add Attendance</div>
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
        <div class="col-md-3">
          <label class="form-label">Work date</label>
          <input class="form-control" name="work_date" type="date" required>
        </div>
        <div class="col-md-2">
          <label class="form-label">Hours</label>
          <input class="form-control" name="hours_worked" type="number" step="0.01" value="8">
        </div>
        <div class="col-md-2">
          <label class="form-label">OT hours</label>
          <input class="form-control" name="ot_hours" type="number" step="0.01" value="0">
        </div>
        <div class="col-md-4">
          <label class="form-label">Notes</label>
          <input class="form-control" name="notes" placeholder="Optional notes">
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
  <div class="card-header">Attendance Logs</div>
  <div class="table-responsive">
    <table class="table table-sm mb-0">
      <thead>
        <tr>
          <th>Employee</th>
          <th>Date</th>
          <th>Hours</th>
          <th>OT</th>
          <th>Notes</th>
        </tr>
      </thead>
      <tbody>
        <?php if(!$entries): ?>
          <tr><td colspan="5" class="text-muted p-3">No attendance logs.</td></tr>
        <?php endif; ?>
        <?php foreach($entries as $t): ?>
          <tr>
            <td><?= htmlspecialchars($t['full_name']) ?></td>
            <td><?= htmlspecialchars($t['work_date']) ?></td>
            <td><?= number_format((float)$t['hours_worked'],2) ?></td>
            <td><?= number_format((float)$t['ot_hours'],2) ?></td>
            <td><?= htmlspecialchars($t['notes'] ?? '-') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include "_footer.php"; ?>
