<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_role(['admin','pharmacist','inventory']);

$has_batches_table = (bool)$pdo->query("
  SELECT 1
  FROM information_schema.tables
  WHERE table_schema = DATABASE()
    AND table_name = 'inventory_batches'
")->fetchColumn();

$filter_q = trim((string)($_GET['q'] ?? ''));
$filter_category_id = (int)($_GET['category_id'] ?? 0);
$filter_status = strtoupper(trim((string)($_GET['status'] ?? 'ALL')));
$allowed_status = ['ALL', 'EXPIRED', 'NEAR_EXPIRY', 'OK', 'NO_EXPIRY'];
if (!in_array($filter_status, $allowed_status, true)) {
  $filter_status = 'ALL';
}

$filter_categories = [];
try {
  $filter_categories = $pdo->query("
    SELECT id, category_name
    FROM categories
    ORDER BY category_name ASC
  ")->fetchAll();
} catch (Throwable $e) {
  $filter_categories = [];
}

$where_parts = ["b.qty_on_hand > 0"];
$params = [];
if ($filter_q !== '') {
  $where_parts[] = "(p.product_name LIKE ? OR b.batch_no LIKE ?)";
  $like = '%' . $filter_q . '%';
  $params[] = $like;
  $params[] = $like;
}
if ($filter_category_id > 0) {
  $where_parts[] = "p.category_id = ?";
  $params[] = $filter_category_id;
}
if ($filter_status === 'EXPIRED') {
  $where_parts[] = "b.expiry_date IS NOT NULL AND b.expiry_date < CURDATE()";
} elseif ($filter_status === 'NEAR_EXPIRY') {
  $where_parts[] = "b.expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)";
} elseif ($filter_status === 'OK') {
  $where_parts[] = "b.expiry_date > DATE_ADD(CURDATE(), INTERVAL 30 DAY)";
} elseif ($filter_status === 'NO_EXPIRY') {
  $where_parts[] = "b.expiry_date IS NULL";
}
$where_sql = implode(' AND ', $where_parts);

$action=$_GET['action']??'';
if($action==='expiry_csv'){
  if(!$has_batches_table){
    header('Content-Type: text/plain');
    http_response_code(500);
    echo "Missing table inventory_batches. Import the database schema first.";
    exit;
  }
  header('Content-Type: text/csv');
  header('Content-Disposition: attachment; filename="expiry_report.csv"');
  $out=fopen('php://output','w');
  fputcsv($out, ['product','category','batch','expiry_date','qty_on_hand','status']);
  $stmt=$pdo->prepare("
    SELECT p.product_name, COALESCE(c.category_name, 'Uncategorized') AS category_name, b.batch_no, b.expiry_date, b.qty_on_hand,
      CASE
        WHEN b.expiry_date IS NULL THEN 'NO_EXPIRY'
        WHEN b.expiry_date < CURDATE() THEN 'EXPIRED'
        WHEN b.expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY) THEN 'NEAR_EXPIRY'
        ELSE 'OK'
      END AS status
    FROM inventory_batches b
    JOIN products p ON p.id=b.product_id
    LEFT JOIN categories c ON c.id=p.category_id
    WHERE $where_sql
    ORDER BY b.expiry_date IS NULL, b.expiry_date ASC, p.product_name ASC
  ");
  $stmt->execute($params);
  while($r=$stmt->fetch()){
    fputcsv($out, [$r['product_name'],$r['category_name'],$r['batch_no'],$r['expiry_date'],$r['qty_on_hand'],$r['status']]);
  }
  fclose($out);
  exit;
}

$expiry_rows = [];
$expiry_error = '';
if($has_batches_table){
  $stmt=$pdo->prepare("
    SELECT p.product_name, COALESCE(c.category_name, 'Uncategorized') AS category_name, b.batch_no, b.expiry_date, b.qty_on_hand,
      CASE
        WHEN b.expiry_date IS NULL THEN 'NO_EXPIRY'
        WHEN b.expiry_date < CURDATE() THEN 'EXPIRED'
        WHEN b.expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY) THEN 'NEAR_EXPIRY'
        ELSE 'OK'
      END AS status
    FROM inventory_batches b
    JOIN products p ON p.id=b.product_id
    LEFT JOIN categories c ON c.id=p.category_id
    WHERE $where_sql
    ORDER BY b.expiry_date IS NULL, b.expiry_date ASC, p.product_name ASC
  ");
  $stmt->execute($params);
  $expiry_rows = $stmt->fetchAll();
} else {
  $expiry_error = "Missing table inventory_batches. Import the database schema first.";
}
$status_classes = [
  'EXPIRED' => 'danger',
  'NEAR_EXPIRY' => 'warning',
  'OK' => 'success',
  'NO_EXPIRY' => 'secondary',
];

include "_header.php";
?>
<h4 class="mb-3">Reports</h4>

<div class="card shadow-sm">
  <div class="card-body">
    <form method="get" class="row g-2 align-items-end mb-3">
      <div class="col-md-4">
        <label class="form-label mb-1">Search</label>
        <input type="text" class="form-control" name="q" value="<?= htmlspecialchars($filter_q) ?>" placeholder="Product or batch">
      </div>
      <div class="col-md-3">
        <label class="form-label mb-1">Category</label>
        <select class="form-select" name="category_id">
          <option value="0">All category</option>
          <?php foreach ($filter_categories as $cat): ?>
            <option value="<?= (int)$cat['id'] ?>" <?= $filter_category_id === (int)$cat['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars((string)$cat['category_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label mb-1">Status</label>
        <select class="form-select" name="status">
          <?php foreach ($allowed_status as $s): ?>
            <option value="<?= htmlspecialchars($s) ?>" <?= $filter_status === $s ? 'selected' : '' ?>><?= htmlspecialchars($s) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2 d-flex gap-2">
        <button class="btn btn-primary w-100" type="submit">Filter</button>
        <a class="btn btn-outline-secondary w-100" href="reports.php">Reset</a>
      </div>
    </form>
    <?php
      $csv_query = http_build_query([
        'action' => 'expiry_csv',
        'q' => $filter_q,
        'category_id' => $filter_category_id,
        'status' => $filter_status,
      ]);
    ?>
    <a class="btn btn-outline-primary" href="reports.php?<?= htmlspecialchars($csv_query) ?>">Download Expiry Report (CSV)</a>
    <div class="text-muted small mt-2">You can open CSV in Excel. (DOH/FDA format depends on your exact logbook requirement.)</div>
  </div>
</div>

<div class="card shadow-sm mt-3">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-striped table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>Product</th>
            <th>Category</th>
            <th>Batch</th>
            <th>Expiry Date</th>
            <th class="text-end">Qty on Hand</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if($expiry_error): ?>
            <tr>
              <td colspan="6" class="text-center text-danger py-4"><?= htmlspecialchars($expiry_error) ?></td>
            </tr>
          <?php elseif(!$expiry_rows): ?>
            <tr>
              <td colspan="6" class="text-center text-muted py-4">No expiry data available.</td>
            </tr>
          <?php else: ?>
            <?php foreach($expiry_rows as $r): ?>
              <?php $badge = $status_classes[$r['status']] ?? 'secondary'; ?>
              <tr>
                <td><?= htmlspecialchars($r['product_name']) ?></td>
                <td><?= htmlspecialchars((string)($r['category_name'] ?? 'Uncategorized')) ?></td>
                <td><?= htmlspecialchars($r['batch_no'] ?? '-') ?></td>
                <td><?= htmlspecialchars($r['expiry_date'] ?? '-') ?></td>
                <td class="text-end"><?= (float)$r['qty_on_hand'] ?></td>
                <td><span class="badge bg-<?= $badge ?>"><?= htmlspecialchars($r['status']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include "_footer.php"; ?>
