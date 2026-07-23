<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_login();

$role = $_SESSION['role'] ?? '';

function dashboard_scalar(PDO $pdo, string $sql, array $params = [], $default = 0) {
  try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $value = $stmt->fetchColumn();
    return $value !== false && $value !== null ? $value : $default;
  } catch (PDOException $e) {
    $errno = (int)($e->errorInfo[1] ?? 0);
    if ($errno === 1146 || $errno === 1054) {
      return $default;
    }
    throw $e;
  }
}

$total_customers = (int)dashboard_scalar($pdo, "SELECT COUNT(*) FROM customers", [], 0);
$total_products = (int)dashboard_scalar(
  $pdo,
  "SELECT COUNT(*) FROM products WHERE is_active=1",
  [],
  (int)dashboard_scalar($pdo, "SELECT COUNT(*) FROM products", [], 0)
);
$today_orders = (int)dashboard_scalar(
  $pdo,
  "SELECT COUNT(*) FROM sales WHERE status='PAID' AND DATE(sale_datetime)=CURDATE()",
  [],
  0
);
$today_sales = (float)dashboard_scalar(
  $pdo,
  "SELECT COALESCE(SUM(grand_total),0) FROM sales WHERE status='PAID' AND DATE(sale_datetime)=CURDATE()",
  [],
  0
);
$total_sales = (float)dashboard_scalar(
  $pdo,
  "SELECT COALESCE(SUM(grand_total),0) FROM sales WHERE status='PAID'",
  [],
  0
);
$today_purchases = (float)dashboard_scalar(
  $pdo,
  "SELECT COALESCE(SUM(total_cost),0) FROM purchases WHERE status='RECEIVED' AND purchase_date=CURDATE()",
  [],
  0
);
if ($today_purchases <= 0) {
  $today_purchases = (float)dashboard_scalar(
    $pdo,
    "SELECT COALESCE(SUM(total_amount),0) FROM purchase_orders WHERE status='Received' AND DATE(created_at)=CURDATE()",
    [],
    0
  );
}
$today_expense = (float)dashboard_scalar(
  $pdo,
  "SELECT COALESCE(SUM(amount),0) FROM expenses WHERE expense_date=CURDATE()",
  [],
  0
);
$today_income = $today_sales - $today_expense;
$today_retail=(float)dashboard_scalar($pdo,"SELECT COALESCE(SUM(grand_total),0) FROM sales WHERE status='PAID' AND transaction_type='RETAIL' AND DATE(sale_datetime)=CURDATE()");
$today_wholesale=(float)dashboard_scalar($pdo,"SELECT COALESCE(SUM(grand_total),0) FROM sales WHERE status='PAID' AND transaction_type='WHOLESALE' AND DATE(sale_datetime)=CURDATE()");
$today_gross_profit=(float)dashboard_scalar($pdo,"SELECT COALESCE(SUM(si.line_total-(si.qty*si.cost_price)),0) FROM sale_items si JOIN sales s ON s.id=si.sale_id WHERE s.status='PAID' AND DATE(s.sale_datetime)=CURDATE()");
$today_net_profit=$today_gross_profit-$today_expense;
$cash_on_hand=(float)dashboard_scalar($pdo,"SELECT COALESCE(SUM(cash_amount-change_amount),0) FROM sales WHERE status='PAID' AND DATE(sale_datetime)=CURDATE()");
$gcash_today=(float)dashboard_scalar($pdo,"SELECT COALESCE(SUM(CASE WHEN payment_method='GCASH' OR payment_provider='GCASH' THEN cashless_amount ELSE 0 END),0) FROM sales WHERE status='PAID' AND DATE(sale_datetime)=CURDATE()");
$customer_balances=(float)dashboard_scalar($pdo,"SELECT COALESCE(SUM(outstanding_balance),0) FROM customers");

$dashboard_metrics = [
  ['value' => number_format($total_customers, 0), 'label' => 'Total Customers', 'class' => 'metric-blue', 'icon' => 'bi-people-fill', 'href' => 'customers.php'],
  ['value' => number_format($total_products, 0), 'label' => 'Total Products', 'class' => 'metric-purple', 'icon' => 'bi-box-seam', 'href' => 'products.php'],
  ['value' => number_format($today_orders, 2), 'label' => 'Today Orders', 'class' => 'metric-green', 'icon' => 'bi-cart-check', 'href' => 'sales_history.php'],
  ['value' => number_format($today_sales, 2), 'label' => 'Today Sales', 'class' => 'metric-blue', 'icon' => 'bi-graph-up-arrow', 'href' => 'pos_sale.php'],
  ['value' => number_format($total_sales, 2), 'label' => 'Total Sales', 'class' => 'metric-orange', 'icon' => 'bi-currency-dollar', 'href' => 'reports.php'],
  ['value' => number_format($today_purchases, 2), 'label' => 'Today Purchases', 'class' => 'metric-purple', 'icon' => 'bi-bag-check', 'href' => 'purchase_orders.php'],
  ['value' => number_format($today_expense, 2), 'label' => 'Today Expense', 'class' => 'metric-orange', 'icon' => 'bi-pie-chart', 'href' => 'expenses.php'],
  ['value' => number_format($today_income, 2), 'label' => 'Today Income', 'class' => 'metric-green', 'icon' => 'bi-wallet2', 'href' => 'banking_system.php'],
  ['value'=>number_format($today_retail,2),'label'=>'Retail Sales Today','class'=>'metric-blue','icon'=>'bi-shop','href'=>'sales_history.php'],
  ['value'=>number_format($today_wholesale,2),'label'=>'Wholesale Sales Today','class'=>'metric-purple','icon'=>'bi-boxes','href'=>'sales_history.php'],
  ['value'=>number_format($today_gross_profit,2),'label'=>'Gross Profit Today','class'=>'metric-green','icon'=>'bi-graph-up','href'=>'reports.php'],
  ['value'=>number_format($today_net_profit,2),'label'=>'Net Profit Today','class'=>'metric-green','icon'=>'bi-cash-coin','href'=>'reports.php'],
  ['value'=>number_format($cash_on_hand,2),'label'=>'Cash on Hand','class'=>'metric-orange','icon'=>'bi-wallet','href'=>'banking_system.php'],
  ['value'=>number_format($gcash_today,2),'label'=>'GCash Collections','class'=>'metric-blue','icon'=>'bi-phone','href'=>'banking_system.php'],
  ['value'=>number_format($customer_balances,2),'label'=>'Customer Balances','class'=>'metric-orange','icon'=>'bi-person-lines-fill','href'=>'customers.php'],
];

try {
  $low = $pdo->query("
    SELECT p.id, p.product_name, v.stock_on_hand, p.reorder_level, p.min_stock
    FROM v_stock_per_product v
    JOIN products p ON p.id=v.product_id
    WHERE p.is_active=1 AND v.stock_on_hand <= p.reorder_level
    ORDER BY v.stock_on_hand ASC, p.product_name ASC
    LIMIT 10
  ")->fetchAll();
} catch (PDOException $e) {
  if ((int)($e->errorInfo[1] ?? 0) === 1146) {
    // Fallback when view is missing.
    try {
      $low = $pdo->query("
        SELECT p.id, p.product_name, COALESCE(SUM(b.qty_on_hand),0) AS stock_on_hand, p.reorder_level, p.min_stock
        FROM products p
        LEFT JOIN inventory_batches b ON b.product_id = p.id
        WHERE p.is_active=1
        GROUP BY p.id, p.product_name, p.reorder_level, p.min_stock
        HAVING stock_on_hand <= p.reorder_level
        ORDER BY stock_on_hand ASC, p.product_name ASC
        LIMIT 10
      ")->fetchAll();
    } catch (PDOException $e2) {
      if ((int)($e2->errorInfo[1] ?? 0) === 1146) {
        // If core tables are missing, leave empty results.
        $low = [];
      } else {
        throw $e2;
      }
    }
  } else {
    throw $e;
  }
}

try {
  $expired = $pdo->query("
    SELECT b.id, p.product_name, b.batch_no, b.expiry_date, b.qty_on_hand
    FROM inventory_batches b
    JOIN products p ON p.id=b.product_id
    WHERE b.qty_on_hand>0 AND b.expiry_date IS NOT NULL AND b.expiry_date < CURDATE()
    ORDER BY b.expiry_date ASC
    LIMIT 10
  ")->fetchAll();
} catch (PDOException $e) {
  if ((int)($e->errorInfo[1] ?? 0) === 1146) {
    $expired = [];
  } else {
    throw $e;
  }
}

try {
  $near = $pdo->query("
    SELECT b.id, p.product_name, b.batch_no, b.expiry_date, b.qty_on_hand
    FROM inventory_batches b
    JOIN products p ON p.id=b.product_id
    WHERE b.qty_on_hand>0 AND b.expiry_date IS NOT NULL AND b.expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
    ORDER BY b.expiry_date ASC
    LIMIT 10
  ")->fetchAll();
} catch (PDOException $e) {
  if ((int)($e->errorInfo[1] ?? 0) === 1146) {
    $near = [];
  } else {
    throw $e;
  }
}

include "_header.php";
?>
<style>
  .metric-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(185px, 1fr));
    gap: 8px;
    margin-bottom: 14px;
  }
  .metric-card {
    position: relative;
    overflow: hidden;
    border-radius: 10px;
    padding: 10px 12px;
    color: #fff;
    min-height: 74px;
    box-shadow: 0 6px 14px rgba(20, 24, 35, .10);
    text-decoration: none;
    display: block;
    transition: transform .15s ease, box-shadow .15s ease, filter .15s ease;
  }
  .metric-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 18px rgba(20, 24, 35, .16);
    filter: saturate(1.06);
    color: #fff;
  }
  .metric-card:focus-visible {
    outline: 2px solid rgba(255,255,255,.9);
    outline-offset: 2px;
    color: #fff;
  }
  .metric-value {
    font-size: 27px;
    line-height: 1;
    font-weight: 700;
    letter-spacing: .1px;
    margin-bottom: 4px;
  }
  .metric-label {
    font-size: 12px;
    font-weight: 600;
    opacity: .95;
  }
  .metric-icon-wrap {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: rgba(255,255,255,.18);
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
  .metric-icon {
    font-size: 20px;
    opacity: .85;
  }
  .metric-blue { background: linear-gradient(135deg, #2ea8f7 0%, #2c67ec 100%); }
  .metric-purple { background: linear-gradient(135deg, #a650f6 0%, #6b2ed6 100%); }
  .metric-green { background: linear-gradient(135deg, #24c26f 0%, #17a851 100%); }
  .metric-orange { background: linear-gradient(135deg, #f6a20a 0%, #ea7f00 100%); }
  @media (max-width: 768px) {
    .metric-value { font-size: 24px; }
    .metric-label { font-size: 11px; }
  }
</style>

<h4 class="mb-3">Dashboard</h4>
<div class="small text-uppercase text-muted fw-semibold mb-2">Quick Action</div>

<div class="metric-grid">
  <?php foreach ($dashboard_metrics as $m): ?>
    <a class="metric-card <?= htmlspecialchars($m['class']) ?>" href="<?= htmlspecialchars((string)($m['href'] ?? '#')) ?>">
      <div class="metric-value"><?= htmlspecialchars($m['value']) ?></div>
      <div class="metric-label"><?= htmlspecialchars($m['label']) ?></div>
      <span class="metric-icon-wrap"><i class="bi <?= htmlspecialchars($m['icon']) ?> metric-icon" aria-hidden="true"></i></span>
    </a>
  <?php endforeach; ?>
</div>
<div class="row g-3">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-header">Low/Reorder Stock (Top 10)</div>
      <div class="card-body">
        <?php if(!$low): ?><div class="text-muted">No low stock.</div><?php endif; ?>
        <?php foreach($low as $r): ?>
          <div class="d-flex justify-content-between border-bottom py-1">
            <div><?= htmlspecialchars($r['product_name']) ?></div>
            <div><span class="badge bg-warning text-dark"><?= (float)$r['stock_on_hand'] ?></span></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-header">Expired Batches (Top 10)</div>
      <div class="card-body">
        <?php if(!$expired): ?><div class="text-muted">No expired stock.</div><?php endif; ?>
        <?php foreach($expired as $r): ?>
          <div class="border-bottom py-1">
            <div class="fw-semibold"><?= htmlspecialchars($r['product_name']) ?></div>
            <div class="small text-muted">Batch: <?= htmlspecialchars($r['batch_no'] ?? '-') ?> | Exp: <?= htmlspecialchars($r['expiry_date']) ?> | Qty: <?= (float)$r['qty_on_hand'] ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="card shadow-sm">
      <div class="card-header">Near Expiry (Next 30 Days)</div>
      <div class="card-body">
        <?php if(!$near): ?><div class="text-muted">No near-expiry stock.</div><?php endif; ?>
        <?php foreach($near as $r): ?>
          <div class="border-bottom py-1">
            <div class="fw-semibold"><?= htmlspecialchars($r['product_name']) ?></div>
            <div class="small text-muted">Batch: <?= htmlspecialchars($r['batch_no'] ?? '-') ?> | Exp: <?= htmlspecialchars($r['expiry_date']) ?> | Qty: <?= (float)$r['qty_on_hand'] ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
<?php include "_footer.php"; ?>

