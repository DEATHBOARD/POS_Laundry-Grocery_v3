<?php
require_once(__DIR__ . '/../../config/db.php');
require_once(__DIR__ . '/../../lib/auth.php');
require_once(__DIR__ . '/../../lib/commerce.php');
require_login();
ensure_commerce_schema($pdo);

$q = trim($_GET['q'] ?? '');
if ($q === '') {
  header('Content-Type: application/json');
  echo json_encode([]);
  exit;
}

$like = "%$q%";
$stmt = $pdo->prepare("
  SELECT p.id, p.sku, p.barcode, p.piece_barcode, p.pack_barcode, p.case_barcode, p.product_name, p.sell_price, p.piece_price, v.stock_on_hand,
         b.batch_no, b.expiry_date AS next_expiry
  FROM products p
  LEFT JOIN v_stock_per_product v ON v.product_id = p.id
  LEFT JOIN inventory_batches b
    ON b.product_id = p.id
   AND b.qty_on_hand > 0
   AND b.expiry_date IS NOT NULL
   AND b.expiry_date = (
     SELECT MIN(b2.expiry_date)
     FROM inventory_batches b2
     WHERE b2.product_id = p.id
       AND b2.qty_on_hand > 0
       AND b2.expiry_date IS NOT NULL
   )
  WHERE p.is_active=1
    AND (p.product_name LIKE ? OR p.sku LIKE ? OR p.barcode LIKE ? OR p.pack_barcode LIKE ? OR p.case_barcode LIKE ?)
  ORDER BY p.product_name ASC
  LIMIT 12
");
$stmt->execute([$like, $like, $like, $like, $like]);
$rows = $stmt->fetchAll();

$out = [];
foreach ($rows as $r) {
  $out[] = [
    'code' => $r['barcode'] ?: $r['sku'],
    'label' => trim(
      ($r['product_name'] ?? '') .
      ' | SKU: ' . ($r['sku'] ?? '') .
      ' | Barcode: ' . ($r['barcode'] ?? '')
    ),
    'item_no' => (int)$r['id'],
    'batch_no' => $r['batch_no'] ?: '-',
    'product_no' => $r['sku'] ?? '',
    'product_name' => $r['product_name'] ?? '',
    'retail_price' => number_format((float)(($r['piece_price'] ?? 0) > 0 ? $r['piece_price'] : $r['sell_price']), 2),
    'stock' => isset($r['stock_on_hand']) ? number_format((float)$r['stock_on_hand'], 2) : '0.00',
    'exp_date' => $r['next_expiry'] ?: '-'
  ];
}

header('Content-Type: application/json');
echo json_encode($out);
