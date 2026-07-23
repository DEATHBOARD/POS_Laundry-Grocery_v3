<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/audit.php');
require_once(__DIR__ . '/../lib/cash_drawer.php');
require_role(['admin','cashier']);

$err = null;
$ok = null;
$uid = (int)($_SESSION['uid'] ?? 0);
$role = $_SESSION['role'] ?? '';
$schema_missing = false;
ensure_cash_drawer_schema($pdo);

try {
  $open_stmt = $pdo->prepare("SELECT * FROM cashier_shifts WHERE cashier_id=? AND closed_at IS NULL ORDER BY opened_at DESC LIMIT 1");
  $open_stmt->execute([$uid]);
  $open_shift = $open_stmt->fetch();
} catch (PDOException $e) {
  if ((int)($e->errorInfo[1] ?? 0) === 1146) {
    $schema_missing = true;
    $open_stmt = null;
    $open_shift = null;
  } else {
    throw $e;
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $action = $_POST['action'] ?? '';
  try {
    if ($schema_missing) throw new Exception("Database schema is missing. Please import database/database.sql first.");

    if ($action === 'open') {
      if ($open_shift) throw new Exception("You already have an open shift.");
      $opening_cash = round((float)($_POST['opening_cash'] ?? 0), 2);
      $notes = trim((string)($_POST['notes'] ?? ''));
      if ($opening_cash < 0) throw new Exception("Opening cash cannot be negative.");
      $stmt = $pdo->prepare("INSERT INTO cashier_shifts(cashier_id,opening_cash,notes) VALUES (?,?,?)");
      $stmt->execute([$uid,$opening_cash,$notes ?: null]);
      $shiftId = (int)$pdo->lastInsertId();
      audit($pdo,$uid,"SHIFT_OPEN","cashier_shifts",$shiftId,"opening_cash=" . number_format($opening_cash,2,'.',''));
      $ok = "Cash drawer opened.";
    }

    if ($action === 'close') {
      if (!$open_shift) throw new Exception("No open shift to close.");
      $closing_cash = round((float)($_POST['closing_cash'] ?? 0), 2);
      $notes = trim((string)($_POST['notes'] ?? ''));
      if ($closing_cash < 0) throw new Exception("Closing cash cannot be negative.");

      $pdo->beginTransaction();
      $lock = $pdo->prepare("SELECT * FROM cashier_shifts WHERE id=? AND closed_at IS NULL FOR UPDATE");
      $lock->execute([(int)$open_shift['id']]);
      $lockedShift = $lock->fetch();
      if (!$lockedShift) throw new Exception("This shift is already closed.");

      $closedAt = date('Y-m-d H:i:s');
      $drawer = drawer_summary($pdo,$lockedShift,$closedAt);
      $variance = $closing_cash - (float)$drawer['expected_cash'];
      $combined_notes = trim((string)($lockedShift['notes'] ?? ''));
      if ($notes !== '') $combined_notes .= ($combined_notes !== '' ? ' | ' : '') . $notes;

      $stmt = $pdo->prepare("UPDATE cashier_shifts SET closed_at=?,closing_cash=?,total_sales=?,cash_sales=?,cash_in_total=?,cash_out_total=?,expected_cash=?,variance=?,notes=? WHERE id=?");
      $stmt->execute([$closedAt,$closing_cash,$drawer['total_sales'],$drawer['cash_sales'],$drawer['cash_in'],$drawer['cash_out'],$drawer['expected_cash'],$variance,$combined_notes ?: null,(int)$lockedShift['id']]);
      audit($pdo,$uid,"SHIFT_CLOSE","cashier_shifts",(int)$lockedShift['id'],
        "expected=" . number_format((float)$drawer['expected_cash'],2,'.','') .
        " counted=" . number_format($closing_cash,2,'.','') .
        " variance=" . number_format($variance,2,'.',''));
      $pdo->commit();
      $ok = "Cash drawer closed. Variance: " . number_format($variance,2);
    }
  } catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    $err = $e->getMessage();
  }

  if ($open_stmt) {
    $open_stmt->execute([$uid]);
    $open_shift = $open_stmt->fetch();
  }
}

$current_drawer = $open_shift ? drawer_summary($pdo,$open_shift) : null;

$list_sql = "
  SELECT s.*, u.username
  FROM cashier_shifts s
  JOIN users u ON u.id=s.cashier_id
";
if ($role !== 'admin') {
  $list_sql .= " WHERE s.cashier_id=" . (int)$uid;
}
$list_sql .= " ORDER BY s.opened_at DESC LIMIT 100";
$shifts = [];
if (!$schema_missing) {
  try {
    $shifts = $pdo->query($list_sql)->fetchAll();
    foreach ($shifts as &$shiftRow) {
      if (empty($shiftRow['closed_at'])) {
        $live = drawer_summary($pdo,$shiftRow);
        $shiftRow['total_sales'] = $live['total_sales'];
        $shiftRow['cash_sales'] = $live['cash_sales'];
        $shiftRow['cash_in_total'] = $live['cash_in'];
        $shiftRow['cash_out_total'] = $live['cash_out'];
        $shiftRow['expected_cash'] = $live['expected_cash'];
        $shiftRow['variance'] = null;
      }
    }
    unset($shiftRow);
  } catch (PDOException $e) {
    if ((int)($e->errorInfo[1] ?? 0) === 1146) {
      $schema_missing = true;
      $shifts = [];
    } else {
      throw $e;
    }
  }
}

include "_header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Cashier Shifts</h4>
</div>
<?php if ($schema_missing): ?>
  <div class="alert alert-warning">Database schema is missing. Please import database/database.sql first.</div>
<?php endif; ?>

<?php if($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<?php if($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

<div class="row g-3 mb-4">
  <div class="col-lg-6">
    <div class="card shadow-sm h-100">
      <div class="card-header">Open Shift</div>
      <div class="card-body">
        <?php if($open_shift): ?>
          <div class="mb-2">Opened at: <strong><?= htmlspecialchars($open_shift['opened_at']) ?></strong></div>
          <div class="mb-3">Opening cash: <strong>&#8369;<?= number_format((float)$open_shift['opening_cash'],2) ?></strong></div>
          <?php if ($current_drawer): ?>
          <div class="border rounded p-3 mb-3 bg-light">
            <div class="d-flex justify-content-between"><span>Cash sales</span><strong>&#8369;<?= number_format((float)$current_drawer['cash_sales'],2) ?></strong></div>
            <div class="d-flex justify-content-between text-success"><span>Cash in</span><strong>+&#8369;<?= number_format((float)$current_drawer['cash_in'],2) ?></strong></div>
            <div class="d-flex justify-content-between text-danger"><span>Cash out</span><strong>-&#8369;<?= number_format((float)$current_drawer['cash_out'],2) ?></strong></div>
            <hr class="my-2">
            <div class="d-flex justify-content-between fs-5"><span>Expected drawer</span><strong>&#8369;<?= number_format((float)$current_drawer['expected_cash'],2) ?></strong></div>
          </div>
          <?php endif; ?>
          <form method="post" class="row g-2">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
            <input type="hidden" name="action" value="close">
            <div class="col-md-6">
              <label class="form-label">Actual Cash Counted</label>
              <div class="input-group"><span class="input-group-text">&#8369;</span><input class="form-control" name="closing_cash" type="number" min="0" step="0.01" required></div><div class="form-text">Variance = actual counted minus expected drawer.</div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Notes</label>
              <input class="form-control" name="notes" placeholder="Closing notes">
            </div>
            <div class="col-12">
              <button class="btn btn-outline-primary">Close Shift</button>
            </div>
          </form>
        <?php else: ?>
          <form method="post" class="row g-2">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
            <input type="hidden" name="action" value="open">
            <div class="col-md-6">
              <label class="form-label">Opening Cash</label>
              <div class="input-group"><span class="input-group-text">&#8369;</span><input class="form-control" name="opening_cash" type="number" min="0" step="0.01" required></div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Notes</label>
              <input class="form-control" name="notes" placeholder="Opening notes">
            </div>
            <div class="col-12">
              <button class="btn btn-primary">Open Shift</button>
            </div>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-header">Shift History</div>
  <div class="table-responsive">
    <table class="table table-sm table-striped mb-0">
      <thead>
        <tr>
          <?php if($role === 'admin'): ?><th>Cashier</th><?php endif; ?>
          <th>Opened</th>
          <th>Closed</th>
          <th>Opening Cash</th>
          <th>Closing Cash</th>
          <th>Total Sales</th><th>Cash Sales</th><th>Cash In / Out</th><th>Expected</th><th>Variance</th><th>Status</th>
          <th>Notes</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($shifts as $s): ?>
          <tr>
            <?php if($role === 'admin'): ?><td><?= htmlspecialchars($s['username']) ?></td><?php endif; ?>
            <td><?= htmlspecialchars($s['opened_at']) ?></td>
            <td><?= htmlspecialchars($s['closed_at'] ?? '-') ?></td>
            <td>&#8369;<?= number_format((float)$s['opening_cash'],2) ?></td>
            <td>&#8369;<?= number_format((float)($s['closing_cash'] ?? 0),2) ?></td>
            <td>&#8369;<?= number_format((float)($s['total_sales'] ?? 0),2) ?></td>
            <td>&#8369;<?= number_format((float)($s['cash_sales'] ?? 0),2) ?></td>
            <td><span class="text-success">+&#8369;<?= number_format((float)($s['cash_in_total'] ?? 0),2) ?></span> / <span class="text-danger">-&#8369;<?= number_format((float)($s['cash_out_total'] ?? 0),2) ?></span></td>
            <td>&#8369;<?= number_format((float)($s['expected_cash'] ?? 0),2) ?></td>
            <?php if ($s['closed_at']): ?><td class="fw-semibold <?= (float)$s['variance'] < 0 ? 'text-danger' : ((float)$s['variance'] > 0 ? 'text-warning' : 'text-success') ?>">&#8369;<?= number_format((float)$s['variance'],2) ?></td><?php else: ?><td class="text-muted">Pending count</td><?php endif; ?>
            <td><?= $s['closed_at'] ? 'Closed' : 'Open' ?></td>
            <td><?= htmlspecialchars($s['notes'] ?? '') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include "_footer.php"; ?>
