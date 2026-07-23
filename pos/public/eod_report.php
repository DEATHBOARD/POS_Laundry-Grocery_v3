<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/pricing.php');
require_role(['admin','cashier']);
ensure_pricing_schema($pdo);

$pdo->exec("
  CREATE TABLE IF NOT EXISTS restock_requests (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    product_id INT(10) UNSIGNED NOT NULL,
    requested_qty DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    available_qty DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    shortage_qty DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    status ENUM('PENDING','APPROVED','RESOLVED') NOT NULL DEFAULT 'PENDING',
    requested_by INT(10) UNSIGNED DEFAULT NULL,
    approved_by INT(10) UNSIGNED DEFAULT NULL,
    resolved_by INT(10) UNSIGNED DEFAULT NULL,
    note VARCHAR(255) DEFAULT NULL,
    requested_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    approved_at DATETIME DEFAULT NULL,
    resolved_at DATETIME DEFAULT NULL,
    resolved_batch_id BIGINT(20) UNSIGNED DEFAULT NULL,
    PRIMARY KEY (id),
    KEY idx_restock_status (status),
    KEY idx_restock_product (product_id),
    KEY idx_restock_requested_at (requested_at)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
");

$role = $_SESSION['role'] ?? '';
$uid = (int)($_SESSION['uid'] ?? 0);
$report_date = trim($_GET['report_date'] ?? date('Y-m-d'));
$cashier_id = (int)($_GET['cashier_id'] ?? 0);
$schema_missing = false;

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $report_date)) {
  $report_date = date('Y-m-d');
}

if ($role !== 'admin') {
  $cashier_id = $uid;
}

$cashiers = [];
if ($role === 'admin') {
  try {
    $cashiers = $pdo->query("
      SELECT u.id, u.full_name, u.username
      FROM users u
      JOIN roles r ON r.id = u.role_id
      WHERE u.is_active = 1 AND r.role_name IN ('admin','cashier')
      ORDER BY u.full_name ASC
    ")->fetchAll();
  } catch (PDOException $e) {
    if ((int)($e->errorInfo[1] ?? 0) !== 1146) {
      throw $e;
    }
  }
}

$date_start = $report_date . ' 00:00:00';
$date_end = $report_date . ' 23:59:59';

$where = ["s.sale_datetime BETWEEN ? AND ?"];
$params = [$date_start, $date_end];
if ($cashier_id > 0) {
  $where[] = "s.cashier_id = ?";
  $params[] = $cashier_id;
}
$where_sql = implode(" AND ", $where);

$summary = [
  'total_txn' => 0,
  'paid_txn' => 0,
  'paid_sales' => 0.0,
  'void_amount' => 0.0,
  'refund_amount' => 0.0,
  'discount_total' => 0.0,
  'vat_total' => 0.0,
  'paid_amount' => 0.0,
  'cost_of_goods' => 0.0,
  'profit' => 0.0,
];
$payment_rows = [];
$hourly_rows = [];
$shift_rows = [];
$restock_summary = [
  'requested_count' => 0,
  'approved_count' => 0,
  'resolved_count' => 0,
];

try {
  $sum_stmt = $pdo->prepare("
    SELECT
      COUNT(*) AS total_txn,
      SUM(CASE WHEN s.status='PAID' THEN 1 ELSE 0 END) AS paid_txn,
      SUM(CASE WHEN s.status='PAID' THEN s.grand_total ELSE 0 END) AS paid_sales,
      SUM(CASE WHEN s.status='VOID' THEN s.grand_total ELSE 0 END) AS void_amount,
      SUM(CASE WHEN s.status='REFUNDED' THEN s.grand_total ELSE 0 END) AS refund_amount,
      SUM(CASE WHEN s.status='PAID' THEN s.discount_total ELSE 0 END) AS discount_total,
      SUM(CASE WHEN s.status='PAID' THEN s.vat_total ELSE 0 END) AS vat_total,
      SUM(CASE WHEN s.status='PAID' THEN s.amount_paid ELSE 0 END) AS paid_amount
    FROM sales s
    WHERE $where_sql
  ");
  $sum_stmt->execute($params);
  $summary_row = $sum_stmt->fetch();
  if ($summary_row) {
    foreach ($summary as $k => $v) {
      $summary[$k] = is_numeric($summary_row[$k] ?? null) ? (float)$summary_row[$k] : 0.0;
    }
  }

  if ($role === 'admin') {
    $cost_stmt = $pdo->prepare("
      SELECT COALESCE(SUM(si.qty * si.cost_price), 0)
      FROM sale_items si
      JOIN sales s ON s.id=si.sale_id
      WHERE $where_sql AND s.status='PAID'
    ");
    $cost_stmt->execute($params);
    $summary['cost_of_goods'] = (float)$cost_stmt->fetchColumn();
    $summary['profit'] = (float)$summary['paid_sales'] - (float)$summary['vat_total'] - (float)$summary['cost_of_goods'];
  }
  $pay_stmt = $pdo->prepare("
    SELECT s.payment_method, COUNT(*) AS txn_count, SUM(s.grand_total) AS amount
    FROM sales s
    WHERE $where_sql
      AND s.status='PAID'
    GROUP BY s.payment_method
    ORDER BY amount DESC
  ");
  $pay_stmt->execute($params);
  $payment_rows = $pay_stmt->fetchAll();

  $hour_stmt = $pdo->prepare("
    SELECT DATE_FORMAT(s.sale_datetime, '%H:00') AS hour_slot, COUNT(*) AS txn_count, SUM(s.grand_total) AS amount
    FROM sales s
    WHERE $where_sql
      AND s.status='PAID'
    GROUP BY HOUR(s.sale_datetime)
    ORDER BY HOUR(s.sale_datetime) ASC
  ");
  $hour_stmt->execute($params);
  $hourly_rows = $hour_stmt->fetchAll();

  $shift_where = ["DATE(sh.opened_at)=?"];
  $shift_params = [$report_date];
  if ($cashier_id > 0) {
    $shift_where[] = "sh.cashier_id=?";
    $shift_params[] = $cashier_id;
  }
  $shift_where_sql = implode(" AND ", $shift_where);
  $shift_stmt = $pdo->prepare("
    SELECT sh.*, u.full_name, u.username
    FROM cashier_shifts sh
    JOIN users u ON u.id = sh.cashier_id
    WHERE $shift_where_sql
    ORDER BY sh.opened_at ASC
  ");
  $shift_stmt->execute($shift_params);
  $shift_rows = $shift_stmt->fetchAll();

  $restock_stmt = $pdo->prepare("
    SELECT
      SUM(CASE WHEN requested_at BETWEEN ? AND ? THEN 1 ELSE 0 END) AS requested_count,
      SUM(CASE WHEN approved_at BETWEEN ? AND ? THEN 1 ELSE 0 END) AS approved_count,
      SUM(CASE WHEN resolved_at BETWEEN ? AND ? THEN 1 ELSE 0 END) AS resolved_count
    FROM restock_requests
  ");
  $restock_stmt->execute([$date_start, $date_end, $date_start, $date_end, $date_start, $date_end]);
  $restock_row = $restock_stmt->fetch();
  if ($restock_row) {
    $restock_summary['requested_count'] = (int)($restock_row['requested_count'] ?? 0);
    $restock_summary['approved_count'] = (int)($restock_row['approved_count'] ?? 0);
    $restock_summary['resolved_count'] = (int)($restock_row['resolved_count'] ?? 0);
  }
} catch (PDOException $e) {
  if ((int)($e->errorInfo[1] ?? 0) === 1146) {
    $schema_missing = true;
  } else {
    throw $e;
  }
}

$net_sales = (float)$summary['paid_sales'] - (float)$summary['refund_amount'];

include "_header.php";
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">End of Day Report</h4>
  <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">Print</button>
</div>

<?php if ($schema_missing): ?>
  <div class="alert alert-warning">Database schema is missing. Please import database/database.sql first.</div>
<?php endif; ?>

<div class="card shadow-sm mb-3">
  <div class="card-body">
    <form class="row g-2 align-items-end" method="get">
      <div class="col-md-4">
        <label class="form-label" for="report_date">Report date</label>
        <input class="form-control" id="report_date" name="report_date" type="date" value="<?= htmlspecialchars($report_date) ?>">
      </div>
      <?php if ($role === 'admin'): ?>
      <div class="col-md-4">
        <label class="form-label" for="cashier_id">Cashier</label>
        <select class="form-select" id="cashier_id" name="cashier_id">
          <option value="0">All cashiers</option>
          <?php foreach ($cashiers as $c): ?>
            <option value="<?= (int)$c['id'] ?>"<?= $cashier_id === (int)$c['id'] ? ' selected' : '' ?>>
              <?= htmlspecialchars($c['full_name'] ?: $c['username']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php endif; ?>
      <div class="col-md-2">
        <button class="btn btn-primary w-100">Apply</button>
      </div>
      <div class="col-md-2">
        <a class="btn btn-outline-secondary w-100" href="eod_report.php">Today</a>
      </div>
    </form>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-md-3">
    <div class="card shadow-sm h-100">
      <div class="card-body">
        <div class="text-muted small">Paid Sales</div>
        <div class="h4 mb-0"><?= number_format((float)$summary['paid_sales'], 2) ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm h-100">
      <div class="card-body">
        <div class="text-muted small">Net Sales</div>
        <div class="h4 mb-0"><?= number_format($net_sales, 2) ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm h-100">
      <div class="card-body">
        <div class="text-muted small">Void Amount</div>
        <div class="h4 mb-0"><?= number_format((float)$summary['void_amount'], 2) ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm h-100">
      <div class="card-body">
        <div class="text-muted small">Refund Amount</div>
        <div class="h4 mb-0"><?= number_format((float)$summary['refund_amount'], 2) ?></div>
      </div>
    </div>
  </div>
</div>

<?php if ($role === 'admin'): ?>
<div class="row g-3 mb-3">
  <div class="col-md-6"><div class="card shadow-sm h-100"><div class="card-body"><div class="text-muted small">Cost of Goods Sold</div><div class="h4 mb-0"><?= number_format((float)$summary['cost_of_goods'], 2) ?></div></div></div></div>
  <div class="col-md-6"><div class="card shadow-sm h-100"><div class="card-body"><div class="text-muted small">Profit (Sales less VAT and cost)</div><div class="h4 mb-0"><?= number_format((float)$summary['profit'], 2) ?></div></div></div></div>
</div>
<?php endif; ?>
<div class="row g-3">
  <div class="col-lg-6">
    <div class="card shadow-sm">
      <div class="card-header">Transaction Summary</div>
      <div class="table-responsive">
        <table class="table table-sm mb-0">
          <tbody>
            <tr><td>Total Transactions</td><td class="text-end"><?= number_format((float)$summary['total_txn'], 0) ?></td></tr>
            <tr><td>Paid Transactions</td><td class="text-end"><?= number_format((float)$summary['paid_txn'], 0) ?></td></tr>
            <tr><td>Discount Total</td><td class="text-end"><?= number_format((float)$summary['discount_total'], 2) ?></td></tr>
            <tr><td>VAT Total</td><td class="text-end"><?= number_format((float)$summary['vat_total'], 2) ?></td></tr>
            <tr><td>Amount Paid</td><td class="text-end"><?= number_format((float)$summary['paid_amount'], 2) ?></td></tr>
            <tr><td>Restock Requests</td><td class="text-end"><?= number_format((float)$restock_summary['requested_count'], 0) ?></td></tr>
            <tr><td>Restock Approvals</td><td class="text-end"><?= number_format((float)$restock_summary['approved_count'], 0) ?></td></tr>
            <tr><td>Restocks Resolved</td><td class="text-end"><?= number_format((float)$restock_summary['resolved_count'], 0) ?></td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card shadow-sm">
      <div class="card-header">Payment Breakdown (Paid Only)</div>
      <div class="table-responsive">
        <table class="table table-sm mb-0">
          <thead>
            <tr>
              <th>Method</th>
              <th class="text-end">Transactions</th>
              <th class="text-end">Amount</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!$payment_rows): ?>
              <tr><td colspan="3" class="text-center text-muted py-3">No paid sales.</td></tr>
            <?php endif; ?>
            <?php foreach ($payment_rows as $r): ?>
              <tr>
                <td><?= htmlspecialchars($r['payment_method']) ?></td>
                <td class="text-end"><?= number_format((float)$r['txn_count'], 0) ?></td>
                <td class="text-end"><?= number_format((float)$r['amount'], 2) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mt-1">
  <div class="col-lg-6">
    <div class="card shadow-sm">
      <div class="card-header">Hourly Sales (Paid Only)</div>
      <div class="table-responsive">
        <table class="table table-sm mb-0">
          <thead>
            <tr>
              <th>Hour</th>
              <th class="text-end">Transactions</th>
              <th class="text-end">Amount</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!$hourly_rows): ?>
              <tr><td colspan="3" class="text-center text-muted py-3">No paid sales.</td></tr>
            <?php endif; ?>
            <?php foreach ($hourly_rows as $r): ?>
              <tr>
                <td><?= htmlspecialchars($r['hour_slot']) ?></td>
                <td class="text-end"><?= number_format((float)$r['txn_count'], 0) ?></td>
                <td class="text-end"><?= number_format((float)$r['amount'], 2) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card shadow-sm">
      <div class="card-header">Shift Summary</div>
      <div class="table-responsive">
        <table class="table table-sm mb-0">
          <thead>
            <tr>
              <th>Cashier</th>
              <th>Opened</th>
              <th>Closed</th>
              <th class="text-end">Opening</th>
              <th class="text-end">Closing</th>
              <th class="text-end">Sales</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!$shift_rows): ?>
              <tr><td colspan="6" class="text-center text-muted py-3">No shifts found.</td></tr>
            <?php endif; ?>
            <?php foreach ($shift_rows as $r): ?>
              <tr>
                <td><?= htmlspecialchars($r['full_name'] ?: $r['username']) ?></td>
                <td><?= htmlspecialchars($r['opened_at']) ?></td>
                <td><?= htmlspecialchars($r['closed_at'] ?: '-') ?></td>
                <td class="text-end"><?= number_format((float)$r['opening_cash'], 2) ?></td>
                <td class="text-end"><?= number_format((float)($r['closing_cash'] ?? 0), 2) ?></td>
                <td class="text-end"><?= number_format((float)($r['total_sales'] ?? 0), 2) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include "_footer.php"; ?>
