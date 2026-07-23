<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/payroll.php');
require_login();

$is_admin = payroll_is_admin();
$missing = payroll_missing_tables($pdo, ['payroll_periods']);
$err = null;
$ok = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  if (!$is_admin) {
    $err = "View-only access.";
  } else {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
      $name = trim((string)($_POST['period_name'] ?? ''));
      $start = $_POST['start_date'] ?? '';
      $end = $_POST['end_date'] ?? '';
      if ($name === '' || $start === '' || $end === '') {
        $err = "Period name and dates are required.";
      } else {
        $stmt = $pdo->prepare("INSERT INTO payroll_periods(period_name,start_date,end_date,status) VALUES (?,?,?,'OPEN')");
        $stmt->execute([$name,$start,$end]);
        $ok = "Pay period added.";
      }
    }
    if ($action === 'close') {
      $id = (int)($_POST['id'] ?? 0);
      if ($id > 0) {
        $pdo->prepare("UPDATE payroll_periods SET status='CLOSED' WHERE id=?")->execute([$id]);
        $ok = "Pay period closed.";
      }
    }
  }
}

$periods = [];
if (!$missing) {
  $periods = $pdo->query("SELECT * FROM payroll_periods ORDER BY start_date DESC")->fetchAll();
}

include "_header.php";
?>
<h4 class="mb-3">Payroll - Pay Periods</h4>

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
    <div class="card-header">New Pay Period</div>
    <div class="card-body">
      <form method="post" class="row g-2">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
        <input type="hidden" name="action" value="add">
        <div class="col-md-4">
          <label class="form-label">Period name</label>
          <input class="form-control" name="period_name" placeholder="Jan 01 - Jan 15">
        </div>
        <div class="col-md-3">
          <label class="form-label">Start date</label>
          <input class="form-control" name="start_date" type="date">
        </div>
        <div class="col-md-3">
          <label class="form-label">End date</label>
          <input class="form-control" name="end_date" type="date">
        </div>
        <div class="col-md-2 d-flex align-items-end">
          <button class="btn btn-primary w-100">Add</button>
        </div>
      </form>
    </div>
  </div>
<?php else: ?>
  <div class="alert alert-info">You have view-only access.</div>
<?php endif; ?>

<div class="card shadow-sm">
  <div class="card-header">Pay Periods</div>
  <div class="table-responsive">
    <table class="table table-sm mb-0">
      <thead>
        <tr>
          <th>Name</th>
          <th>Start</th>
          <th>End</th>
          <th>Status</th>
          <?php if($is_admin): ?><th>Action</th><?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php if(!$periods): ?>
          <tr><td colspan="<?= $is_admin ? 5 : 4 ?>" class="text-muted p-3">No pay periods yet.</td></tr>
        <?php endif; ?>
        <?php foreach($periods as $p): ?>
          <tr>
            <td><?= htmlspecialchars($p['period_name']) ?></td>
            <td><?= htmlspecialchars($p['start_date']) ?></td>
            <td><?= htmlspecialchars($p['end_date']) ?></td>
            <td><span class="badge bg-<?= $p['status']==='OPEN' ? 'success' : ($p['status']==='CLOSED' ? 'secondary' : 'primary') ?>"><?= htmlspecialchars($p['status']) ?></span></td>
            <?php if($is_admin): ?>
              <td>
                <?php if($p['status']==='OPEN'): ?>
                  <form method="post" class="d-inline">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
                    <input type="hidden" name="action" value="close">
                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                    <button class="btn btn-sm btn-outline-secondary">Close</button>
                  </form>
                <?php else: ?>
                  <span class="text-muted small">Locked</span>
                <?php endif; ?>
              </td>
            <?php endif; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include "_footer.php"; ?>
