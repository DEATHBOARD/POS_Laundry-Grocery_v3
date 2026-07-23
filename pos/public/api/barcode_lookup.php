<?php
declare(strict_types=1);

require_once(__DIR__ . '/../../config/db.php');
require_once(__DIR__ . '/../../lib/commerce.php');

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Accept, Content-Type, X-API-Key');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  http_response_code(405); echo json_encode(['ok'=>false,'error'=>'method_not_allowed']); exit;
}

$keyStmt = $pdo->prepare("SELECT value FROM app_settings WHERE name='barcode_api_key' LIMIT 1");
$keyStmt->execute();
$expectedKey = (string)($keyStmt->fetchColumn() ?: '');
$providedKey = trim((string)($_SERVER['HTTP_X_API_KEY'] ?? ''));
if ($expectedKey === '' || $providedKey === '' || !hash_equals($expectedKey, $providedKey)) {
  http_response_code(401); echo json_encode(['ok'=>false,'error'=>'unauthorized','message'=>'Valid X-API-Key header required.']); exit;
}

$code = trim((string)($_GET['barcode'] ?? $_GET['code'] ?? ''));
if ($code === '' || strlen($code) > 60) {
  http_response_code(422); echo json_encode(['ok'=>false,'error'=>'invalid_barcode']); exit;
}

try {
  ensure_commerce_schema($pdo);
  $product = commerce_find_by_code($pdo, $code);
  if (!$product) {
    http_response_code(404); echo json_encode(['ok'=>false,'error'=>'not_found','barcode'=>$code]); exit;
  }
  $stockStmt = $pdo->prepare('SELECT COALESCE(SUM(qty_on_hand),0) FROM inventory_batches WHERE product_id=?');
  $stockStmt->execute([(int)$product['id']]);
  $pieceStock = (float)$stockStmt->fetchColumn();
  $metaStmt = $pdo->prepare('SELECT c.category_name,u.unit_name FROM products p LEFT JOIN categories c ON c.id=p.category_id LEFT JOIN units u ON u.id=p.unit_id WHERE p.id=?');
  $metaStmt->execute([(int)$product['id']]);
  $meta = $metaStmt->fetch() ?: [];
  $scanUnit = (string)($product['_scan_unit'] ?? 'PIECE');
  $multiplier = commerce_multiplier($product, $scanUnit);
  $price = commerce_auto_price($product, $multiplier, $scanUnit, 'AUTO');

  echo json_encode(['ok'=>true,'query_barcode'=>$code,'matched_unit'=>$scanUnit,'unit_multiplier'=>$multiplier,'product'=>[
    'id'=>(int)$product['id'],'sku'=>(string)$product['sku'],'name'=>(string)$product['product_name'],
    'category'=>(string)($meta['category_name'] ?? ''),'base_unit'=>(string)($meta['unit_name'] ?? 'Piece'),
    'barcodes'=>['piece'=>(string)($product['piece_barcode'] ?: $product['barcode'] ?: ''),'pack'=>(string)($product['pack_barcode'] ?? ''),'carton'=>(string)($product['case_barcode'] ?? '')],
    'prices'=>['retail'=>(float)$product['sell_price'],'wholesale'=>(float)($product['wholesale_price'] ?? 0),'pack'=>(float)($product['pack_price'] ?? 0),'carton'=>(float)($product['case_price'] ?? 0),'scanned_unit_price'=>round((float)$price['price']*$multiplier,2),'currency'=>'PHP'],
    'conversion'=>['pieces_per_pack'=>(float)($product['pieces_per_pack'] ?? 1),'pieces_per_carton'=>(float)($product['pieces_per_case'] ?? 1)],
    'inventory'=>['pieces_on_hand'=>$pieceStock,'packs_available'=>floor($pieceStock/max(1,(float)($product['pieces_per_pack'] ?? 1))),'cartons_available'=>floor($pieceStock/max(1,(float)($product['pieces_per_case'] ?? 1)))]
  ]], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
  http_response_code(500); echo json_encode(['ok'=>false,'error'=>'server_error']);
}