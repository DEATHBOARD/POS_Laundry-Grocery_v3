<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');

require_role(['admin']);

$total = max(0, (int)($_GET['total'] ?? 100));
$qty = max(0, (float)($_GET['qty'] ?? 10));
$pharmacy = isset($_GET['pharmacy']) ? max(0, (int)$_GET['pharmacy']) : (int)ceil($total / 2);
$grocery = isset($_GET['grocery']) ? max(0, (int)$_GET['grocery']) : max(0, $total - $pharmacy);

$schema_checks = [
  'products' => false,
  'inventory_batches' => false,
  'units' => false,
];
$stmt = $pdo->query("
  SELECT table_name
  FROM information_schema.tables
  WHERE table_schema = DATABASE()
");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
  $name = $row['table_name'];
  if (array_key_exists($name, $schema_checks)) {
    $schema_checks[$name] = true;
  }
}

$missing = [];
foreach ($schema_checks as $table => $exists) {
  if (!$exists) { $missing[] = $table; }
}
if ($missing) {
  echo "<h3>Seed failed</h3>";
  echo "<p>Missing tables: " . htmlspecialchars(implode(', ', $missing)) . "</p>";
  echo "<p>Import database/database.sql first.</p>";
  exit;
}

$units = $pdo->query("SELECT id, unit_name FROM units ORDER BY id")->fetchAll();
if (!$units) {
  echo "<h3>Seed failed</h3>";
  echo "<p>No units found.</p>";
  exit;
}

$unit_map = [];
foreach ($units as $u) {
  $unit_map[strtolower($u['unit_name'])] = (int)$u['id'];
}
$unit_pharmacy = $unit_map['pcs'] ?? (int)$units[0]['id'];
$unit_grocery = $unit_map['kg'] ?? $unit_map['pack'] ?? (int)$units[0]['id'];

$cat_map = [];
$cats = $pdo->query("SELECT id, category_name FROM categories ORDER BY id")->fetchAll();
foreach ($cats as $c) {
  $cat_map[strtolower($c['category_name'])] = (int)$c['id'];
}
$cat_pharmacy = $cat_map['pharmacy'] ?? null;
$cat_grocery = $cat_map['grocery'] ?? null;

$insert_product = $pdo->prepare("
  INSERT INTO products (
    sku, barcode, product_name, category_id, unit_id, cost_price, sell_price,
    vat_rate, is_medicine, is_rx, is_regulated, requires_batch, track_expiry,
    min_stock, reorder_level, is_active
  ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,1)
");
$insert_batch = $pdo->prepare("
  INSERT INTO inventory_batches (
    product_id, supplier_id, batch_no, expiry_date, purchase_date,
    qty_received, qty_on_hand, unit_cost, selling_price_override
  ) VALUES (?,?,?,?,?,?,?,?,?)
");

$seed_tag = date('YmdHis');
$today = date('Y-m-d');
$expiry = date('Y-m-d', strtotime('+365 days'));
$created = 0;

$pdo->beginTransaction();
try {
  for ($i = 1; $i <= $pharmacy; $i++) {
    $sku = "PH-SEED-$seed_tag-" . str_pad((string)$i, 4, '0', STR_PAD_LEFT);
    $name = "Pharmacy Seed Product $i";
    $cost = 5.00 + ($i % 10);
    $sell = $cost + 2.00;
    $insert_product->execute([
      $sku,
      null,
      $name,
      $cat_pharmacy,
      $unit_pharmacy,
      $cost,
      $sell,
      0.00,
      1,
      0,
      0,
      1,
      1,
      5.00,
      10.00,
    ]);
    $pid = (int)$pdo->lastInsertId();
    $insert_batch->execute([
      $pid,
      null,
      "SEED-$seed_tag-$i",
      $expiry,
      $today,
      $qty,
      $qty,
      $cost,
      null,
    ]);
    $created++;
  }

  for ($i = 1; $i <= $grocery; $i++) {
    $sku = "GR-SEED-$seed_tag-" . str_pad((string)$i, 4, '0', STR_PAD_LEFT);
    $name = "Grocery Seed Product $i";
    $cost = 10.00 + ($i % 10);
    $sell = $cost + 3.00;
    $insert_product->execute([
      $sku,
      null,
      $name,
      $cat_grocery,
      $unit_grocery,
      $cost,
      $sell,
      0.00,
      0,
      0,
      0,
      0,
      0,
      5.00,
      10.00,
    ]);
    $pid = (int)$pdo->lastInsertId();
    $insert_batch->execute([
      $pid,
      null,
      "SEED-$seed_tag-G$i",
      null,
      $today,
      $qty,
      $qty,
      $cost,
      null,
    ]);
    $created++;
  }

  $pdo->commit();
} catch (Exception $e) {
  $pdo->rollBack();
  echo "<h3>Seed failed</h3>";
  echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
  exit;
}

echo "<h3>Seed complete</h3>";
echo "<p>Created $created products with $qty stock each.</p>";
echo "<p><a href='../public/products.php'>Go to Products</a></p>";
