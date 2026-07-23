<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/audit.php');
require_once(__DIR__ . '/../lib/cash_drawer.php');
require_role(['admin','cashier']);

$err = null;
$ok = null;
$uid = (int)($_SESSION['uid'] ?? 0);
$role = (string)($_SESSION['role'] ?? '');
ensure_cash_drawer_schema($pdo);

try {
  $pdo->exec("
    CREATE TABLE IF NOT EXISTS cash_movements (
      id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
      shift_id BIGINT UNSIGNED NOT NULL,
      cashier_id INT UNSIGNED NOT NULL,
      movement_type ENUM('IN','OUT') NOT NULL,
      amount DECIMAL(12,2) NOT NULL,
      reason VARCHAR(200) NOT NULL,
      reference_no VARCHAR(100) NULL,
      notes VARCHAR(500) NULL,
      created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (id),
      KEY idx_cash_movements_shift (shift_id),
      KEY idx_cash_movements_cashier_date (cashier_id, created_at),
      CONSTRAINT fk_cash_movements_shift FOREIGN KEY (shift_id) REFERENCES cashier_shifts(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
      CONSTRAINT fk_cash_movements_cashier FOREIGN KEY (cashier_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
    ) ENGINE=InnoDB
  ");
} catch (PDOException $e) {
  $err = "Cash movement database setup failed: " . $e->getMessage();
}

$open_stmt = $pdo->prepare("
  SELECT * FROM cashier_shifts
  WHERE cashier_id=? AND closed_at IS NULL
  ORDER BY opened_at DESC LIMIT 1
");
$open_stmt->execute([$uid]);
$open_shift = $open_stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  try {
    if (!$open_shift) {
      throw new Exception("Open a cashier shift before recording cash in or cash out.");
    }
    $movement_type = strtoupper(trim((string)($_POST['movement_type'] ?? '')));
    $amount = round((float)($_POST['amount'] ?? 0), 2);
    $reason = trim((string)($_POST['reason'] ?? ''));
    $reference_no = trim((string)($_POST['reference_no'] ?? ''));
    $notes = trim((string)($_POST['notes'] ?? ''));

    if (!in_array($movement_type, ['IN', 'OUT'], true)) {
      throw new Exception("Select Cash In or Cash Out.");
    }
    if ($amount <= 0) {
      throw new Exception("Amount must be greater than zero.");
    }
    if ($reason === '') {
      throw new Exception("Reason is required.");
    }
    if (mb_strlen($reason) > 200 || mb_strlen($reference_no) > 100 || mb_strlen($notes) > 500) {
      throw new Exception("One or more entries are too long.");
    }

    $stmt = $pdo->prepare("
      INSERT INTO cash_movements
        (shift_id, cashier_id, movement_type, amount, reason, reference_no, notes)
      VALUES (?,?,?,?,?,?,?)
    ");
    $stmt->execute([
      (int)$open_shift['id'], $uid, $movement_type, $amount, $reason,
      $reference_no !== '' ? $reference_no : null,
      $notes !== '' ? $notes : null
    ]);
    $movement_id = (int)$pdo->lastInsertId();
    audit(
      $pdo,
      $uid,
      $movement_type === 'IN' ? 'CASH_IN' : 'CASH_OUT',
      'cash_movements',
      $movement_id,
      "amount=" . number_format($amount, 2, '.', '') . " reason=" . $reason
    );
    $ok = $movement_type === 'IN' ? "Cash-in recorded." : "Cash-out recorded.";
  } catch (Throwable $e) {
    $err = $e->getMessage();
  }
}

$today_params = [];
$today_where = "DATE(cm.created_at)=CURDATE()";
if ($role !== 'admin') {
  $today_where .= " AND cm.cashier_id=?";
  $today_params[] = $uid;
}
$today_stmt = $pdo->prepare("
  SELECT
    COALESCE(SUM(CASE WHEN cm.movement_type='IN' THEN cm.amount ELSE 0 END),0) AS cash_in,
    COALESCE(SUM(CASE WHEN cm.movement_type='OUT' THEN cm.amount ELSE 0 END),0) AS cash_out
  FROM cash_movements cm
  WHERE {$today_where}
");
$today_stmt->execute($today_params);
$today_totals = $today_stmt->fetch() ?: ['cash_in' => 0, 'cash_out' => 0];

$shift_totals = ['cash_in' => 0, 'cash_out' => 0];
$shift_cash_sales = 0.0;
$expected_cash = null;
if ($open_shift) {
  $drawer = drawer_summary($pdo,$open_shift);
  $shift_totals = ['cash_in'=>$drawer['cash_in'],'cash_out'=>$drawer['cash_out']];
  $shift_cash_sales = (float)$drawer['cash_sales'];
  $expected_cash = (float)$drawer['expected_cash'];
}

$list_params = [];
$list_where = '1=1';
if ($role !== 'admin') {
  $list_where = 'cm.cashier_id=?';
  $list_params[] = $uid;
}
$list_stmt = $pdo->prepare("
  SELECT cm.*, u.username, s.opened_at, s.closed_at
  FROM cash_movements cm
  JOIN users u ON u.id=cm.cashier_id
  JOIN cashier_shifts s ON s.id=cm.shift_id
  WHERE {$list_where}
  ORDER BY cm.created_at DESC, cm.id DESC
  LIMIT 250
");
$list_stmt->execute($list_params);
$movements = $list_stmt->fetchAll();

include "_header.php";
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h4 class="mb-1">Cash In / Cash Out</h4>
    <div class="text-muted small">Record money added to or removed from the active cash drawer.</div>
  </div>
  <a class="btn btn-outline-secondary" href="shifts.php">Manage Shifts</a>
</div>

<?php if ($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<?php if ($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card shadow-sm h-100 border-success">
      <div class="card-body">
        <div class="text-muted small">Today's Cash In<?= $role === 'admin' ? ' (All Cashiers)' : '' ?></div>
        <div class="fs-3 fw-bold text-success"><?= number_format((float)$today_totals['cash_in'], 2) ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm h-100 border-danger">
      <div class="card-body">
        <div class="text-muted small">Today's Cash Out<?= $role === 'admin' ? ' (All Cashiers)' : '' ?></div>
        <div class="fs-3 fw-bold text-danger"><?= number_format((float)$today_totals['cash_out'], 2) ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm h-100 border-primary">
      <div class="card-body">
        <div class="text-muted small">Expected Current Drawer</div>
        <div class="fs-3 fw-bold text-primary"><?= $expected_cash === null ? 'No open shift' : number_format($expected_cash, 2) ?></div>
        <?php if ($open_shift): ?>
          <div class="small text-muted">Opening + cash sales + cash in âˆ’ cash out</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="card shadow-sm mb-4">
  <div class="card-header">New Cash Movement</div>
  <div class="card-body">
    <?php if (!$open_shift): ?>
      <div class="alert alert-warning mb-0">
        You need an open cashier shift before recording a movement.
        <a href="shifts.php" class="alert-link">Open a shift</a>.
      </div>
    <?php else: ?>
      <div class="small text-muted mb-3">
        Active shift opened <?= htmlspecialchars($open_shift['opened_at']) ?> Â·
        Opening cash &#8369;<?= number_format((float)$open_shift['opening_cash'], 2) ?> Â·
        Cash sales &#8369;<?= number_format($shift_cash_sales, 2) ?>
      </div>
      <form method="post" class="row g-3" id="cashMovementForm">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
        <div class="col-md-2">
          <label class="form-label" for="movement_type">Type</label>
          <select class="form-select" id="movement_type" name="movement_type" required>
            <option value="IN">Cash In</option>
            <option value="OUT">Cash Out</option>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label" for="amount">Amount</label>
          <input class="form-control" id="amount" name="amount" type="number" min="0.01" step="0.01" required>
        </div>
        <div class="col-md-4">
          <label class="form-label" for="reason">Reason</label>
          <input class="form-control" id="reason" name="reason" maxlength="200" placeholder="e.g. Petty cash replenishment" required>
        </div>
        <div class="col-md-4">
          <label class="form-label" for="reference_no">Reference (optional)</label>
          <input class="form-control" id="reference_no" name="reference_no" maxlength="100" placeholder="Receipt or reference number">
        </div>
        <div class="col-12">
          <label class="form-label" for="notes">Notes (optional)</label>
          <textarea class="form-control" id="notes" name="notes" maxlength="500" rows="2"></textarea>
        </div>
        <div class="col-12">
          <button class="btn btn-primary" id="saveMovementBtn">Record Cash In</button>
        </div>
      </form>
    <?php endif; ?>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-header">Movement History</div>
  <div class="table-responsive">
    <table class="table table-sm table-striped align-middle mb-0">
      <thead>
        <tr>
          <th>Date & Time</th>
          <?php if ($role === 'admin'): ?><th>Cashier</th><?php endif; ?>
          <th>Type</th>
          <th class="text-end">Amount</th>
          <th>Reason</th>
          <th>Reference</th>
          <th>Notes</th>
          <th>Shift</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$movements): ?>
          <tr><td colspan="<?= $role === 'admin' ? 8 : 7 ?>" class="text-center text-muted py-4">No cash movements recorded.</td></tr>
        <?php endif; ?>
        <?php foreach ($movements as $movement): ?>
          <tr>
            <td><?= htmlspecialchars($movement['created_at']) ?></td>
            <?php if ($role === 'admin'): ?><td><?= htmlspecialchars($movement['username']) ?></td><?php endif; ?>
            <td>
              <?php if ($movement['movement_type'] === 'IN'): ?>
                <span class="badge bg-success">Cash In</span>
              <?php else: ?>
                <span class="badge bg-danger">Cash Out</span>
              <?php endif; ?>
            </td>
            <td class="text-end fw-semibold <?= $movement['movement_type'] === 'IN' ? 'text-success' : 'text-danger' ?>">
              <?= $movement['movement_type'] === 'IN' ? '+' : 'âˆ’' ?><?= number_format((float)$movement['amount'], 2) ?>
            </td>
            <td><?= htmlspecialchars($movement['reason']) ?></td>
            <td><?= htmlspecialchars($movement['reference_no'] ?? '-') ?></td>
            <td><?= htmlspecialchars($movement['notes'] ?? '-') ?></td>
            <td>
              #<?= (int)$movement['shift_id'] ?>
              <span class="badge <?= $movement['closed_at'] ? 'bg-secondary' : 'bg-primary' ?>">
                <?= $movement['closed_at'] ? 'Closed' : 'Open' ?>
              </span>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
(function () {
  var form = document.getElementById('cashMovementForm');
  var type = document.getElementById('movement_type');
  var amount = document.getElementById('amount');
  var reason = document.getElementById('reason');
  var button = document.getElementById('saveMovementBtn');

  var syncType = function () {
    if (!type || !button) return;
    var isIn = type.value === 'IN';
    button.textContent = isIn ? 'Record Cash In' : 'Record Cash Out';
    button.className = isIn ? 'btn btn-success' : 'btn btn-danger';
  };
  if (type) {
    type.addEventListener('change', syncType);
    syncType();
  }
  if (form) {
    form.addEventListener('submit', function (event) {
      var label = type.value === 'IN' ? 'Cash In' : 'Cash Out';
      var message = 'Confirm ' + label + '\n\n'
        + 'Amount: ' + Number(amount.value || 0).toFixed(2) + '\n'
        + 'Reason: ' + (reason.value || '-') + '\n\n'
        + 'Record this drawer movement?';
      if (!window.confirm(message)) event.preventDefault();
    });
  }
})();
</script>

<?php include "_footer.php"; ?>