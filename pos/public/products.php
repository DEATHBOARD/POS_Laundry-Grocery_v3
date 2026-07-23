<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/audit.php');
require_once(__DIR__ . '/../lib/commerce.php');
require_role(['admin','inventory','pharmacist']);
ensure_commerce_schema($pdo);

$schema_missing = false;
try {
  $categories = $pdo->query("SELECT id, category_name FROM categories ORDER BY category_name")->fetchAll();
  $units = $pdo->query("SELECT id, unit_name FROM units ORDER BY unit_name")->fetchAll();
  $suppliers = $pdo->query("SELECT id, supplier_name FROM suppliers WHERE is_active=1 ORDER BY supplier_name")->fetchAll();
} catch (PDOException $e) {
  if ((int)($e->errorInfo[1] ?? 0) === 1146) {
    $schema_missing = true;
    $categories = [];
    $units = [];
    $suppliers = [];
  } else {
    throw $e;
  }
}

$has_wholesale_price = false;
if (!$schema_missing) {
  try {
    $col = $pdo->query("SHOW COLUMNS FROM products LIKE 'wholesale_price'")->fetch();
    if (!$col) {
      $pdo->exec("ALTER TABLE products ADD COLUMN wholesale_price DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER sell_price");
    }
    $has_wholesale_price = true;
  } catch (PDOException $e) {
    if ((int)($e->errorInfo[1] ?? 0) !== 1146) {
      throw $e;
    }
  }
}

$has_expiry_date = false;
if (!$schema_missing) {
  try {
    $col = $pdo->query("SHOW COLUMNS FROM products LIKE 'expiry_date'")->fetch();
    if (!$col) {
      $pdo->exec("ALTER TABLE products ADD COLUMN expiry_date DATE NULL AFTER reorder_level");
    }
    $has_expiry_date = true;
  } catch (PDOException $e) {
    if ((int)($e->errorInfo[1] ?? 0) !== 1146) {
      throw $e;
    }
  }
}

$err=null; $ok=null;
$selected_type = $_POST['product_type'] ?? 'pharmacy';

function generate_product_sku(PDO $pdo, bool $is_pharmacy): string {
  $prefix = $is_pharmacy ? 'PHARM-' : 'GROC-';
  for ($i = 0; $i < 30; $i++) {
    $candidate = $prefix . date('ymdHis') . sprintf('%03d', random_int(0, 999));
    $check = $pdo->prepare("SELECT 1 FROM products WHERE sku=? LIMIT 1");
    $check->execute([$candidate]);
    if (!$check->fetchColumn()) {
      return $candidate;
    }
    usleep(1000);
  }
  throw new Exception("Unable to generate unique SKU. Please try again.");
}

function generate_product_barcode(PDO $pdo): string {
  for ($i = 0; $i < 30; $i++) {
    $candidate = date('ymdHis') . sprintf('%02d', random_int(0, 99));
    $check = $pdo->prepare("SELECT 1 FROM products WHERE barcode=? LIMIT 1");
    $check->execute([$candidate]);
    if (!$check->fetchColumn()) {
      return $candidate;
    }
    usleep(1000);
  }
  throw new Exception("Unable to generate unique barcode. Please try again.");
}

function sku_from_category_and_barcode(string $category_name, string $barcode): ?string {
  $clean = preg_replace('/[^A-Za-z0-9]/', '', trim($barcode));
  if ($clean === '') {
    return null;
  }
  $cat = sku_token($category_name, 16);
  if ($cat === '') {
    $cat = 'GEN';
  }
  return $cat . '-' . $clean;
}

function sku_token(string $value, int $max_len): string {
  $clean = strtoupper((string)preg_replace('/[^A-Za-z0-9]/', '', $value));
  if ($clean === '') {
    return '';
  }
  return substr($clean, 0, $max_len);
}

function category_name_by_id(PDO $pdo, ?int $category_id): string {
  if (empty($category_id) || $category_id <= 0) {
    return '';
  }
  $stmt = $pdo->prepare("SELECT category_name FROM categories WHERE id=? LIMIT 1");
  $stmt->execute([$category_id]);
  return (string)($stmt->fetchColumn() ?: '');
}

function save_product_commerce(PDO $pdo, int $id): void {
  $retailMarkup=max(0,(float)($_POST['retail_markup']??25)); $wholesaleMarkup=max(0,(float)($_POST['wholesale_markup']??10));
  $discounted=max(0,(float)($_POST['discounted_retail_price']??0)); $casePrice=max(0,(float)($_POST['case_price']??0)); $packPrice=max(0,(float)($_POST['pack_price']??0));
  $pack=max(1,(float)($_POST['pieces_per_pack']??1)); $case=max($pack,(float)($_POST['pieces_per_case']??1)); $minimum=max(1,(float)($_POST['min_wholesale_qty']??12));
  $pieceBarcode=trim((string)($_POST['barcode']??'')); $packBarcode=trim((string)($_POST['pack_barcode']??'')); $caseBarcode=trim((string)($_POST['case_barcode']??''));
  $brand=trim((string)($_POST['brand']??'')); $supplierId=(int)($_POST['default_supplier_id']??0);
  $retailPrice=max(0,(float)($_POST['sell_price']??0)); $piecePrice=max(0,(float)($_POST['piece_price']??$retailPrice));
  commerce_validate_barcodes($pdo,$id,[$pieceBarcode,$packBarcode,$caseBarcode]);
  if($supplierId>0){$check=$pdo->prepare("SELECT 1 FROM suppliers WHERE id=? AND is_active=1");$check->execute([$supplierId]);if(!$check->fetchColumn())throw new Exception('Selected supplier is invalid.');}
  $pdo->prepare('UPDATE products SET brand=?,default_supplier_id=?,piece_barcode=?,pack_barcode=?,case_barcode=?,piece_price=?,retail_markup=?,wholesale_markup=?,discounted_retail_price=?,case_price=?,pack_price=?,pieces_per_pack=?,pieces_per_case=?,min_wholesale_qty=? WHERE id=?')->execute([$brand?:null,$supplierId?:null,$pieceBarcode?:null,$packBarcode?:null,$caseBarcode?:null,$piecePrice,$retailMarkup,$wholesaleMarkup,$discounted,$casePrice,$packPrice,$pack,$case,$minimum,$id]);
}
function ensure_unique_product_codes(PDO $pdo, string $sku, string $barcode, int $exclude_id = 0): void {
  $stmt = $pdo->prepare("SELECT id, product_name, is_active FROM products WHERE id <> ? AND (sku = ? OR (barcode IS NOT NULL AND barcode = ?)) LIMIT 1");
  $stmt->execute([$exclude_id, $sku, $barcode]);
  $existing = $stmt->fetch();
  if ($existing) {
    $status = (int)$existing['is_active'] === 1 ? 'active' : 'inactive';
    throw new Exception("This barcode/SKU already belongs to '{$existing['product_name']}' (product #{$existing['id']}, $status). Edit or reactivate that product instead.");
  }
}
function generate_sku_from_name_category(PDO $pdo, string $product_name, string $category_name): string {
  $cat = sku_token($category_name, 6);
  if ($cat === '') {
    $cat = 'GEN';
  }
  $name = sku_token($product_name, 8);
  if ($name === '') {
    $name = 'ITEM';
  }
  $base = $cat . '-' . $name;
  for ($i = 0; $i < 200; $i++) {
    $candidate = $i === 0 ? $base : ($base . '-' . sprintf('%02d', $i));
    $check = $pdo->prepare("SELECT 1 FROM products WHERE sku=? LIMIT 1");
    $check->execute([$candidate]);
    if (!$check->fetchColumn()) {
      return $candidate;
    }
  }
  throw new Exception("Unable to generate unique SKU from product name/category. Please try again.");
}

if (($_GET['action'] ?? '') === 'online_lookup') {
  header('Content-Type: application/json; charset=utf-8');
  $query = trim((string)($_GET['q'] ?? $_GET['barcode'] ?? ''));
  if ($query === '' || strlen($query) > 120) {
    http_response_code(422); echo json_encode(['ok'=>false,'message'=>'Enter a product name, category, or barcode.']); exit;
  }
  $digits = preg_replace('/[^0-9]/', '', $query);
  $exactBarcode = preg_match('/^[0-9\s-]+$/', $query) && strlen($digits) >= 7 && strlen($digits) <= 14;
  if ($exactBarcode) {
    $url='https://world.openfoodfacts.org/api/v3/product/'.rawurlencode($digits).'?fields=code,product_name,product_name_en,brands,quantity,categories,categories_tags,image_front_small_url';
  } else {
    $url='https://world.openfoodfacts.org/cgi/search.pl?'.http_build_query([
      'search_terms'=>$query,'search_simple'=>1,'action'=>'process','json'=>1,'page_size'=>10,
      'fields'=>'code,product_name,product_name_en,brands,quantity,categories,categories_tags,image_front_small_url'
    ]);
  }
  $body=false; $networkError='';
  if(function_exists('curl_init')){
    $ch=curl_init($url);curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>true,CURLOPT_CONNECTTIMEOUT=>8,CURLOPT_TIMEOUT=>25,CURLOPT_USERAGENT=>'POS-Laundry-Grocery/3.0 (local inventory lookup)',CURLOPT_HTTPHEADER=>['Accept: application/json']]);
    $body=curl_exec($ch);$networkError=(string)curl_error($ch);$code=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);curl_close($ch);if($code<200||$code>=300)$body=false;
  }elseif(filter_var(ini_get('allow_url_fopen'),FILTER_VALIDATE_BOOLEAN)){
    $ctx=stream_context_create(['http'=>['timeout'=>25,'ignore_errors'=>true,'header'=>"Accept: application/json\r\nUser-Agent: POS-Laundry-Grocery/3.0 (local inventory lookup)\r\n"]]);$body=@file_get_contents($url,false,$ctx);
  }
  if($body===false){http_response_code(502);echo json_encode(['ok'=>false,'message'=>'The online product service is unavailable. Try again shortly.']);exit;}
  $response=json_decode($body,true);$sourceProducts=[];
  if($exactBarcode&&is_array($response['product']??null))$sourceProducts[]=$response['product'];
  elseif(!$exactBarcode&&is_array($response['products']??null))$sourceProducts=$response['products'];
  $products=[];
  foreach($sourceProducts as $product){
    if(!is_array($product))continue;$name=trim((string)($product['product_name']??$product['product_name_en']??''));$code=(string)($product['code']??'');
    if($name===''&&$code==='')continue;
    $products[]=['barcode'=>$code,'name'=>$name,'brand'=>trim((string)($product['brands']??'')),'size'=>trim((string)($product['quantity']??'')),'categories'=>trim((string)($product['categories']??'')),'category_tags'=>array_values(array_filter((array)($product['categories_tags']??[]),'is_string')),'image'=>(string)($product['image_front_small_url']??'')];
  }
  echo json_encode(['ok'=>true,'products'=>$products,'count'=>count($products),'query'=>$query],JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);exit;
}
if (($_GET['action'] ?? '') === 'export_csv') {
  header('Content-Type: text/csv');
  header('Content-Disposition: attachment; filename="products_export.csv"');
  $out = fopen('php://output', 'w');
  fputcsv($out, [
    'product_type',
    'sku',
    'barcode',
    'product_name',
    'category_name',
    'category_id',
    'unit_name',
    'unit_id',
    'supplier_price',
    'sell_price',
    'wholesale_price',
    'vat_rate',
    'is_rx',
    'is_regulated',
    'requires_batch',
    'track_expiry',
    'min_stock',
    'reorder_level',
    'expiry_date',
    'stock_on_hand',
  ]);
  $export_rows = [];
  if (!$schema_missing) {
    try {
      $export_rows = $pdo->query("
        SELECT p.*, c.category_name, u.unit_name, COALESCE(v.stock_on_hand, 0) AS stock_on_hand
        FROM products p
        JOIN units u ON u.id = p.unit_id
        LEFT JOIN categories c ON c.id = p.category_id
        LEFT JOIN v_stock_per_product v ON v.product_id = p.id
        ORDER BY p.product_name ASC, p.id ASC
      ")->fetchAll();
    } catch (PDOException $e) {
      if ((int)($e->errorInfo[1] ?? 0) !== 1146) {
        throw $e;
      }
    }
  }
  foreach ($export_rows as $r) {
    fputcsv($out, [
      (int)$r['is_medicine'] === 1 ? 'pharmacy' : 'grocery',
      $r['sku'],
      $r['barcode'] ?? '',
      $r['product_name'],
      $r['category_name'] ?? '',
      $r['category_id'] ?? '',
      $r['unit_name'] ?? '',
      $r['unit_id'],
      $r['cost_price'],
      $r['sell_price'],
      $r['wholesale_price'] ?? 0,
      $r['vat_rate'],
      $r['is_rx'],
      $r['is_regulated'],
      $r['requires_batch'],
      $r['track_expiry'],
      $r['min_stock'],
      $r['reorder_level'],
      $r['expiry_date'] ?? '',
      $r['stock_on_hand'] ?? 0,
    ]);
  }
  fclose($out);
  exit;
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check();
  try{
    if ($schema_missing) {
      throw new Exception("Database schema is missing. Please import database/database.sql first.");
    }
    $action = $_POST['action'] ?? 'add';

    if ($action === 'add') {
      $product_type = $_POST['product_type'] ?? 'pharmacy';
      $is_pharmacy = $product_type === 'pharmacy';
      $product_name = trim((string)($_POST['product_name'] ?? ''));
      $category_id = $_POST['category_id'] !== '' ? (int)$_POST['category_id'] : null;
      if (empty($category_id) || $category_id <= 0) {
        throw new Exception("Category is required.");
      }
      $category_name = category_name_by_id($pdo, $category_id);
      $barcode = trim((string)($_POST['barcode'] ?? ''));
      if ($barcode === '') {
        $barcode = generate_product_barcode($pdo);
      }
      $sku = sku_from_category_and_barcode($category_name, $barcode);
      if ($sku === null) {
        $sku = generate_sku_from_name_category($pdo, $product_name, $category_name);
      }
      ensure_unique_product_codes($pdo, $sku, $barcode);
      commerce_validate_barcodes($pdo, 0, [$barcode, (string)($_POST['pack_barcode']??''), (string)($_POST['case_barcode']??'')]);
      $is_medicine = $is_pharmacy ? 1 : 0;
      $is_rx = $is_pharmacy ? (int)($_POST['is_rx'] ?? 0) : 0;
      $is_regulated = $is_pharmacy ? (int)($_POST['is_regulated'] ?? 0) : 0;
      $requires_batch = (int)($_POST['requires_batch'] ?? ($is_pharmacy ? 1 : 0));
      $track_expiry = (int)($_POST['track_expiry'] ?? ($is_pharmacy ? 1 : 0));
      $expiry_date = trim((string)($_POST['expiry_date'] ?? ''));
      if ($expiry_date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $expiry_date)) {
        throw new Exception("Invalid expiry date.");
      }
      $stmt=$pdo->prepare("INSERT INTO products(sku,barcode,product_name,category_id,unit_id,cost_price,sell_price,wholesale_price,vat_rate,is_medicine,is_rx,is_regulated,requires_batch,track_expiry,min_stock,reorder_level,expiry_date,is_active) 
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,1)");
      $stmt->execute([
        $sku, $barcode !== '' ? $barcode : null, $product_name,
        $category_id, (int)$_POST['unit_id'],
        (float)$_POST['cost_price'], (float)$_POST['sell_price'], (float)($_POST['wholesale_price'] ?? 0), (float)($_POST['vat_rate']??0),
        $is_medicine, $is_rx, $is_regulated,
        $requires_batch, $track_expiry,
        (float)($_POST['min_stock']??0),(float)($_POST['reorder_level']??0),
        $expiry_date !== '' ? $expiry_date : null
      ]);
      $pid=(int)$pdo->lastInsertId();
      save_product_commerce($pdo,$pid);
      audit($pdo, $_SESSION['uid'], "CREATE_PRODUCT", "products", $pid, $_POST['product_name']);
      $ok="Product added.";
    }

    if ($action === 'edit') {
      $id = (int)($_POST['id'] ?? 0);
      $product_type = $_POST['product_type'] ?? 'pharmacy';
      $is_pharmacy = $product_type === 'pharmacy';
      $barcode = trim((string)($_POST['barcode'] ?? ''));
      $category_id = $_POST['category_id'] !== '' ? (int)$_POST['category_id'] : null;
      if (empty($category_id) || $category_id <= 0) {
        throw new Exception("Category is required.");
      }
      $category_name = category_name_by_id($pdo, $category_id);
      if ($barcode === '') {
        $barcode = generate_product_barcode($pdo);
      }
      $sku = sku_from_category_and_barcode($category_name, $barcode);
      if ($sku === null) {
        $sku = generate_sku_from_name_category($pdo, trim((string)($_POST['product_name'] ?? '')), $category_name);
      }
      ensure_unique_product_codes($pdo, $sku, $barcode, $id);
      commerce_validate_barcodes($pdo, $id, [$barcode, (string)($_POST['pack_barcode']??''), (string)($_POST['case_barcode']??'')]);
      $is_medicine = $is_pharmacy ? 1 : 0;
      $is_rx = $is_pharmacy ? (int)($_POST['is_rx'] ?? 0) : 0;
      $is_regulated = $is_pharmacy ? (int)($_POST['is_regulated'] ?? 0) : 0;
      $requires_batch = (int)($_POST['requires_batch'] ?? ($is_pharmacy ? 1 : 0));
      $track_expiry = (int)($_POST['track_expiry'] ?? ($is_pharmacy ? 1 : 0));
      $expiry_date = trim((string)($_POST['expiry_date'] ?? ''));
      if ($expiry_date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $expiry_date)) {
        throw new Exception("Invalid expiry date.");
      }
      if ($id <= 0) {
        throw new Exception("Invalid product.");
      }
      $stmt=$pdo->prepare("
        UPDATE products
        SET sku=?, barcode=?, product_name=?, category_id=?, unit_id=?, cost_price=?, sell_price=?, wholesale_price=?, vat_rate=?,
            is_medicine=?, is_rx=?, is_regulated=?, requires_batch=?, track_expiry=?, min_stock=?, reorder_level=?, expiry_date=?
        WHERE id=?
      ");
      $stmt->execute([
        $sku, $barcode !== '' ? $barcode : null, trim($_POST['product_name']),
        $category_id, (int)$_POST['unit_id'],
        (float)$_POST['cost_price'], (float)$_POST['sell_price'], (float)($_POST['wholesale_price'] ?? 0), (float)($_POST['vat_rate']??0),
        $is_medicine, $is_rx, $is_regulated,
        $requires_batch, $track_expiry,
        (float)($_POST['min_stock']??0),(float)($_POST['reorder_level']??0),
        $expiry_date !== '' ? $expiry_date : null,
        $id
      ]);
      save_product_commerce($pdo,$id);
      audit($pdo, $_SESSION['uid'], "UPDATE_PRODUCT", "products", $id, $_POST['product_name']);
      $ok="Product updated.";
    }

    if ($action === 'delete') {
      $id = (int)($_POST['id'] ?? 0);
      if ($id <= 0) {
        throw new Exception("Invalid product.");
      }
      $stmt = $pdo->prepare("UPDATE products SET is_active=0 WHERE id=?");
      $stmt->execute([$id]);
      audit($pdo, $_SESSION['uid'], "DELETE_PRODUCT", "products", $id, "deactivated");
      $ok="Product removed.";
    }

    if ($action === 'batch_upload') {
      if (!isset($_FILES['product_file']) || ($_FILES['product_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new Exception("Upload failed. Please choose a CSV file.");
      }
      $tmp = $_FILES['product_file']['tmp_name'];
      $fh = fopen($tmp, 'r');
      if (!$fh) {
        throw new Exception("Unable to read uploaded file.");
      }
      $header = fgetcsv($fh);
      if (!$header) {
        fclose($fh);
        throw new Exception("CSV header row is missing.");
      }

      $header_map = [];
      foreach ($header as $i => $h) {
        $key = strtolower(trim((string)$h));
        if ($key !== '') {
          $header_map[$key] = $i;
        }
      }

      $required = ['product_name','product_type'];
      $missing = [];
      foreach ($required as $req) {
        if (!array_key_exists($req, $header_map)) {
          $missing[] = $req;
        }
      }
      if (!array_key_exists('unit_id', $header_map) && !array_key_exists('unit_name', $header_map)) {
        $missing[] = 'unit_name or unit_id';
      }
      if ($missing) {
        fclose($fh);
        throw new Exception("Missing required columns: " . implode(', ', $missing));
      }

      $unit_lookup = [];
      foreach ($units as $u) {
        $unit_lookup[strtolower($u['unit_name'])] = (int)$u['id'];
      }
      $default_unit_id = 0;
      if (array_key_exists('pcs', $unit_lookup)) {
        $default_unit_id = $unit_lookup['pcs'];
      } elseif (array_key_exists('piece', $unit_lookup)) {
        $default_unit_id = $unit_lookup['piece'];
      } elseif (!empty($units)) {
        $default_unit_id = (int)$units[0]['id'];
      }
      $category_lookup = [];
      foreach ($categories as $c) {
        $category_lookup[strtolower($c['category_name'])] = (int)$c['id'];
      }

      $insert = $pdo->prepare("INSERT INTO products(sku,barcode,product_name,category_id,unit_id,cost_price,sell_price,wholesale_price,vat_rate,is_medicine,is_rx,is_regulated,requires_batch,track_expiry,min_stock,reorder_level,expiry_date,is_active) 
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,1)");
      $insert_batch = null;
      try {
        $insert_batch = $pdo->prepare("INSERT INTO inventory_batches(product_id,supplier_id,batch_no,expiry_date,purchase_date,qty_received,qty_on_hand,unit_cost) VALUES (?,?,?,?,?,?,?,?)");
      } catch (PDOException $e) {
        if ((int)($e->errorInfo[1] ?? 0) !== 1146) {
          throw $e;
        }
      }

      $row_num = 1;
      $inserted = 0;
      $stock_batches_added = 0;
      $errors = [];

      while (($row = fgetcsv($fh)) !== false) {
        $row_num++;
        $is_blank = true;
        foreach ($row as $cell) {
          if (trim((string)$cell) !== '') { $is_blank = false; break; }
        }
        if ($is_blank) { continue; }

        $get = function(string $key) use ($row, $header_map): string {
          if (!array_key_exists($key, $header_map)) { return ''; }
          $idx = $header_map[$key];
          return isset($row[$idx]) ? trim((string)$row[$idx]) : '';
        };

        $product_type = strtolower($get('product_type'));
        if ($product_type === '') { $product_type = 'pharmacy'; }
        if ($product_type !== 'pharmacy' && $product_type !== 'grocery') {
          $errors[] = "Row $row_num: invalid product_type.";
          continue;
        }
        $is_pharmacy = $product_type === 'pharmacy';

        $product_name = $get('product_name');
        if ($product_name === '') {
          $errors[] = "Row $row_num: product_name is required.";
          continue;
        }
        $barcode = $get('barcode');
        if ($barcode === '') {
          $barcode = generate_product_barcode($pdo);
        }

        $unit_id = 0;
        $unit_id_raw = $get('unit_id');
        if ($unit_id_raw !== '' && ctype_digit($unit_id_raw)) {
          $unit_id = (int)$unit_id_raw;
        } else {
          $unit_name = strtolower($get('unit_name'));
          if ($unit_name !== '' && array_key_exists($unit_name, $unit_lookup)) {
            $unit_id = $unit_lookup[$unit_name];
          }
        }
        if ($unit_id <= 0) {
          $unit_id = $default_unit_id;
        }
        if ($unit_id <= 0) {
          $errors[] = "Row $row_num: unit_id or unit_name not found.";
          continue;
        }

        $category_id = null;
        $category_id_raw = $get('category_id');
        if ($category_id_raw !== '' && ctype_digit($category_id_raw)) {
          $category_id = (int)$category_id_raw;
        } else {
          $category_name = strtolower($get('category_name'));
          if ($category_name !== '') {
            if (array_key_exists($category_name, $category_lookup)) {
              $category_id = $category_lookup[$category_name];
            } else {
              $errors[] = "Row $row_num: category_name not found.";
              continue;
            }
          }
        }
        $resolved_category_name = $category_id ? category_name_by_id($pdo, $category_id) : ($is_pharmacy ? 'Pharmacy' : 'Grocery');
        $sku = sku_from_category_and_barcode($resolved_category_name, $barcode);
        if ($sku === null) {
          $sku = generate_sku_from_name_category($pdo, $product_name, $resolved_category_name);
        }

        $supplier_price_raw = $get('supplier_price');
        if ($supplier_price_raw === '') {
          $supplier_price_raw = $get('cost_price');
        }
        $cost_price = (float)($supplier_price_raw !== '' ? $supplier_price_raw : 0);
        $sell_price = (float)($get('sell_price') !== '' ? $get('sell_price') : 0);
        $wholesale_price = (float)($get('wholesale_price') !== '' ? $get('wholesale_price') : 0);
        $vat_rate = (float)($get('vat_rate') !== '' ? $get('vat_rate') : 0);
        $min_stock = (float)($get('min_stock') !== '' ? $get('min_stock') : 0);
        $reorder_level = (float)($get('reorder_level') !== '' ? $get('reorder_level') : 0);
        $stock_on_hand = (float)($get('stock_on_hand') !== '' ? $get('stock_on_hand') : 0);
        $expiry_date_raw = $get('expiry_date');
        $expiry_date = '';
        if ($expiry_date_raw !== '') {
          $date_formats = ['Y-m-d', 'n/j/Y', 'm/d/Y', 'n/j/y', 'm/d/y'];
          foreach ($date_formats as $fmt) {
            $dt = DateTime::createFromFormat($fmt, $expiry_date_raw);
            if ($dt instanceof DateTime) {
              $expiry_date = $dt->format('Y-m-d');
              break;
            }
          }
          if ($expiry_date === '') {
            $ts = strtotime($expiry_date_raw);
            if ($ts !== false) {
              $expiry_date = date('Y-m-d', $ts);
            } else {
              $errors[] = "Row $row_num: invalid expiry_date format.";
              continue;
            }
          }
        }

        $bool = function(string $val): int {
          $v = strtolower($val);
          return in_array($v, ['1','true','yes','y'], true) ? 1 : 0;
        };
        $is_rx = $is_pharmacy ? $bool($get('is_rx')) : 0;
        $is_regulated = $is_pharmacy ? $bool($get('is_regulated')) : 0;

        $requires_batch_raw = $get('requires_batch');
        $track_expiry_raw = $get('track_expiry');
        $requires_batch = $requires_batch_raw !== '' ? $bool($requires_batch_raw) : ($is_pharmacy ? 1 : 0);
        $track_expiry = $track_expiry_raw !== '' ? $bool($track_expiry_raw) : ($is_pharmacy ? 1 : 0);

        try {
          $insert->execute([
            $sku,
            $barcode !== '' ? $barcode : null,
            $product_name,
            $category_id,
            $unit_id,
            $cost_price,
            $sell_price,
            $wholesale_price,
            $vat_rate,
            $is_pharmacy ? 1 : 0,
            $is_rx,
            $is_regulated,
            $requires_batch,
            $track_expiry,
            $min_stock,
            $reorder_level,
            $expiry_date !== '' ? $expiry_date : null,
          ]);
          $pid = (int)$pdo->lastInsertId();
          if ($insert_batch && $stock_on_hand > 0) {
            $batch_no = $sku . '-OPEN-' . $row_num;
            $insert_batch->execute([
              $pid,
              null,
              $batch_no,
              $expiry_date !== '' ? $expiry_date : null,
              date('Y-m-d'),
              $stock_on_hand,
              $stock_on_hand,
              $cost_price,
            ]);
            $stock_batches_added++;
          }
          audit($pdo, $_SESSION['uid'], "CREATE_PRODUCT", "products", $pid, $product_name);
          $inserted++;
        } catch (PDOException $e) {
          $msg = $e->getCode() === '23000' ? 'duplicate SKU or barcode' : 'insert failed';
          $errors[] = "Row $row_num: $msg.";
        }
      }
      fclose($fh);

      $ok = "Batch upload completed. Added $inserted product(s)";
      if ($stock_batches_added > 0) {
        $ok .= " with $stock_batches_added opening stock batch(es)";
      }
      $ok .= ".";
      if ($errors) {
        $err = "Upload errors: " . implode(' | ', $errors);
      }
    }
  }catch(Exception $e){ $err=$e->getMessage(); }
}

$q=trim($_GET['q']??'');
$category_filter = (int)($_GET['category'] ?? 0);
$expiry_filter = strtolower(trim((string)($_GET['expiry'] ?? '')));
$allowed_expiry_filters = ['', 'expired', 'near_30', 'with_expiry', 'no_expiry'];
if (!in_array($expiry_filter, $allowed_expiry_filters, true)) {
  $expiry_filter = '';
}
$sort = $_GET['sort'] ?? 'name';
$dir = strtolower($_GET['dir'] ?? 'asc') === 'desc' ? 'desc' : 'asc';
$page = max(1, (int)($_GET['page'] ?? 1));
$per_page = 20;
$sort_map = [
  'sku' => 'p.sku',
  'name' => 'p.product_name',
  'unit' => 'u.unit_name',
  'sell' => 'p.sell_price',
  'stock' => 'v.stock_on_hand',
  'flags' => 'p.is_medicine',
];
$sort_key = array_key_exists($sort, $sort_map) ? $sort : 'name';
$order_by = $sort_map[$sort_key] . ' ' . $dir;
if ($sort_key === 'flags') {
  $order_by = "p.is_medicine $dir, p.is_rx $dir, p.is_regulated $dir, p.product_name ASC";
}
$params=[];
$where = "WHERE p.is_active=1";
if($q!==''){ $where.=" AND (p.product_name LIKE ? OR p.sku LIKE ? OR p.barcode LIKE ?)"; $params[]="%$q%"; $params[]="%$q%"; $params[]="%$q%"; }
if ($category_filter > 0) {
  $where .= " AND p.category_id = ?";
  $params[] = $category_filter;
}
if ($expiry_filter === 'expired') {
  $where .= " AND p.expiry_date IS NOT NULL AND p.expiry_date < CURDATE()";
} elseif ($expiry_filter === 'near_30') {
  $where .= " AND p.expiry_date IS NOT NULL AND p.expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)";
} elseif ($expiry_filter === 'with_expiry') {
  $where .= " AND p.expiry_date IS NOT NULL";
} elseif ($expiry_filter === 'no_expiry') {
  $where .= " AND p.expiry_date IS NULL";
}
$total_rows = 0;
$total_pages = 1;
$rows = [];
if (!$schema_missing) {
  try {
    $count_sql = "SELECT COUNT(*) FROM products p $where";
    $stmt = $pdo->prepare($count_sql);
    $stmt->execute($params);
    $total_rows = (int)$stmt->fetchColumn();
    $total_pages = max(1, (int)ceil($total_rows / $per_page));
    if ($page > $total_pages) { $page = $total_pages; }
    $offset = ($page - 1) * $per_page;

    $sql="SELECT p.*, u.unit_name, c.category_name, ds.supplier_name, v.stock_on_hand
          FROM products p
          JOIN units u ON u.id=p.unit_id
          LEFT JOIN categories c ON c.id=p.category_id
          LEFT JOIN suppliers ds ON ds.id=p.default_supplier_id
          LEFT JOIN v_stock_per_product v ON v.product_id=p.id
          $where";
    $sql.=" ORDER BY $order_by LIMIT $per_page OFFSET $offset";
    $stmt=$pdo->prepare($sql); $stmt->execute($params);
    $rows=$stmt->fetchAll();
  } catch (PDOException $e) {
    if ((int)($e->errorInfo[1] ?? 0) === 1146) {
      try {
        $count_sql = "SELECT COUNT(*) FROM products p $where";
        $stmt = $pdo->prepare($count_sql);
        $stmt->execute($params);
        $total_rows = (int)$stmt->fetchColumn();
        $total_pages = max(1, (int)ceil($total_rows / $per_page));
        if ($page > $total_pages) { $page = $total_pages; }
        $offset = ($page - 1) * $per_page;

        $sql="SELECT p.*, u.unit_name, c.category_name, ds.supplier_name, COALESCE(SUM(b.qty_on_hand),0) AS stock_on_hand
              FROM products p
              JOIN units u ON u.id=p.unit_id
              LEFT JOIN categories c ON c.id=p.category_id
              LEFT JOIN suppliers ds ON ds.id=p.default_supplier_id
              LEFT JOIN inventory_batches b ON b.product_id=p.id
              $where
              GROUP BY p.id";
        $sql.=" ORDER BY $order_by LIMIT $per_page OFFSET $offset";
        $stmt=$pdo->prepare($sql); $stmt->execute($params);
        $rows=$stmt->fetchAll();
      } catch (PDOException $e2) {
        if ((int)($e2->errorInfo[1] ?? 0) !== 1146) {
          throw $e2;
        }
      }
    } else {
      throw $e;
    }
  }
}

$product_summary = ['active_products' => 0, 'low_stock' => 0, 'out_of_stock' => 0, 'inventory_value' => 0];
if (!$schema_missing) {
  try {
    $summary_row = $pdo->query("
      SELECT COUNT(*) AS active_products,
             SUM(CASE WHEN COALESCE(v.stock_on_hand,0) <= 0 THEN 1 ELSE 0 END) AS out_of_stock,
             SUM(CASE WHEN COALESCE(v.stock_on_hand,0) > 0 AND COALESCE(v.stock_on_hand,0) <= p.reorder_level THEN 1 ELSE 0 END) AS low_stock,
             COALESCE(SUM(COALESCE(v.stock_on_hand,0) * p.cost_price),0) AS inventory_value
      FROM products p LEFT JOIN v_stock_per_product v ON v.product_id=p.id
      WHERE p.is_active=1
    ")->fetch();
    if ($summary_row) $product_summary = $summary_row;
  } catch (PDOException $e) {
    // Keep zero summaries while the inventory view is unavailable.
  }
}
include "_header.php";
?>
<?php
function sort_link(string $label, string $key, string $current_sort, string $current_dir, string $q, int $category_filter, string $expiry_filter): string {
  $dir = ($current_sort === $key && $current_dir === 'asc') ? 'desc' : 'asc';
  $params = ['q' => $q, 'category' => $category_filter, 'expiry' => $expiry_filter, 'sort' => $key, 'dir' => $dir];
  $url = '?' . http_build_query($params);
  $icon = '';
  if ($current_sort === $key) {
    $icon = $current_dir === 'asc' ? '<i class="bi bi-caret-up-fill ms-1"></i>' : '<i class="bi bi-caret-down-fill ms-1"></i>';
  }
  return '<a class="text-decoration-none text-dark" href="' . htmlspecialchars($url) . '">' . htmlspecialchars($label) . $icon . '</a>';
}

function page_link(int $page, string $q, string $sort, string $dir, int $category_filter, string $expiry_filter): string {
  $params = ['q' => $q, 'category' => $category_filter, 'expiry' => $expiry_filter, 'sort' => $sort, 'dir' => $dir, 'page' => $page];
  return '?' . http_build_query($params);
}
?>
<style>
  .inventory-hero{background:linear-gradient(135deg,#0d6efd,#084298);color:#fff;border:0}
  .inventory-metric{border:0;border-left:4px solid var(--bs-primary);height:100%}
  .inventory-metric .value{font-size:1.4rem;font-weight:700}
  .product-table th{white-space:nowrap;font-size:.75rem;text-transform:uppercase;letter-spacing:.035em}
  .product-table td{vertical-align:middle}
</style>
<div class="card inventory-hero shadow-sm mb-3">
  <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div><div class="text-white-50 small text-uppercase fw-semibold">Inventory workspace</div><h3 class="mb-1">Products</h3><p class="mb-0 text-white-50">Manage your catalog, pricing, and stock health in one place.</p></div>
    <div class="d-flex flex-wrap gap-2"><a class="btn btn-light" href="stockin.php"><i class="bi bi-box-arrow-in-down me-1"></i>Stock-in</a><button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#addProductModal"><i class="bi bi-plus-lg me-1"></i>Add product</button></div>
  </div>
</div>

<?php if($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<?php if($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

<div class="row g-3 mb-3">
  <div class="col-6 col-xl-3"><div class="card inventory-metric shadow-sm"><div class="card-body"><div class="small text-muted">Active products</div><div class="value"><?= number_format((float)$product_summary['active_products']) ?></div></div></div></div>
  <div class="col-6 col-xl-3"><div class="card inventory-metric shadow-sm"><div class="card-body"><div class="small text-muted">Low stock</div><div class="value text-warning"><?= number_format((float)$product_summary['low_stock']) ?></div></div></div></div>
  <div class="col-6 col-xl-3"><div class="card inventory-metric shadow-sm"><div class="card-body"><div class="small text-muted">Out of stock</div><div class="value text-danger"><?= number_format((float)$product_summary['out_of_stock']) ?></div></div></div></div>
  <div class="col-6 col-xl-3"><div class="card inventory-metric shadow-sm"><div class="card-body"><div class="small text-muted">Inventory value</div><div class="value"><?= number_format((float)$product_summary['inventory_value'],2) ?></div></div></div></div>
</div>

<div class="card shadow-sm mb-4">
  <div class="card-body">
    <form class="row g-2 align-items-end" method="get" id="productFilterForm">
      <div class="col-12 col-lg"><label class="form-label small fw-semibold">Search catalog</label><input class="form-control" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Name, SKU, or barcode"></div>
      <div class="col-6 col-lg-auto"><label class="form-label small fw-semibold">Category</label><select class="form-select" id="filter_category" name="category"><option value="0">All categories</option><?php foreach($categories as $c): ?><option value="<?= (int)$c['id'] ?>"<?= $category_filter === (int)$c['id'] ? ' selected' : '' ?>><?= htmlspecialchars($c['category_name']) ?></option><?php endforeach; ?></select></div>
      <div class="col-6 col-lg-auto"><label class="form-label small fw-semibold">Expiry</label><select class="form-select" id="filter_expiry" name="expiry"><option value="">All expiry</option><option value="expired"<?= $expiry_filter === 'expired' ? ' selected' : '' ?>>Expired</option><option value="near_30"<?= $expiry_filter === 'near_30' ? ' selected' : '' ?>>Near 30 days</option><option value="with_expiry"<?= $expiry_filter === 'with_expiry' ? ' selected' : '' ?>>With expiry</option><option value="no_expiry"<?= $expiry_filter === 'no_expiry' ? ' selected' : '' ?>>No expiry</option></select></div>
      <input type="hidden" name="sort" value="<?= htmlspecialchars($sort_key) ?>"><input type="hidden" name="dir" value="<?= htmlspecialchars($dir) ?>"><input type="hidden" name="page" value="1">
      <div class="col-12 col-lg-auto"><button class="btn btn-primary"><i class="bi bi-search me-1"></i>Search</button> <a class="btn btn-outline-secondary" href="products.php">Reset</a></div>
    </form>
  </div>
  <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="small text-muted"><?= (int)$total_rows ?> matching product<?= $total_rows === 1 ? '' : 's' ?></div>
    <div class="d-flex flex-wrap gap-2"><button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#batchUploadModal"><i class="bi bi-upload me-1"></i>Batch upload</button><a class="btn btn-sm btn-outline-secondary" href="products.php?action=export_csv"><i class="bi bi-download me-1"></i>Export CSV</a></div>
  </div>
</div>

<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <form method="post" class="row g-2">
        <div class="modal-header">
          <h5 class="modal-title" id="addProductModalLabel">Add Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
          <input type="hidden" name="action" value="add">
          <div class="card border-primary-subtle bg-light mb-3" id="onlineSearchPanel">
            <div class="card-body">
              <label class="form-label fw-semibold" for="onlineProductQuery"><i class="bi bi-cloud-download me-1"></i>Search products online</label>
              <div class="input-group">
                <input class="form-control" id="onlineProductQuery" placeholder="Product name, category, or barcode" autocomplete="off">
                <button class="btn btn-primary" type="button" id="onlineProductSearchBtn">Search</button>
              </div>
              <div class="form-text">Search by name or category for related products, or enter a barcode for an exact match.</div>
              <div id="onlineLookupStatus" class="small mt-2" role="status" aria-live="polite"></div>
              <div id="onlineProductResults" class="row g-2 mt-1"></div>
            </div>
          </div>
          <div class="alert alert-success d-none align-items-center justify-content-between gap-2" id="onlineProductSelected">
            <div><i class="bi bi-check-circle-fill me-1"></i><strong id="onlineSelectedName">Product selected</strong><div class="small">Complete the category and pricing details below, then click Save.</div></div>
            <button type="button" class="btn btn-sm btn-outline-success text-nowrap" id="onlineSearchAgainBtn">Search Again</button>
          </div>
          <div class="row g-2" id="addProductFields">
            <input type="hidden" name="product_type" id="product_type" value="pharmacy">
            <div class="col-md-3">
              <label class="form-label" for="sku">SKU</label>
              <input class="form-control" id="sku" name="sku" placeholder="Auto-generated from product name + category" readonly>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="barcode">Barcode (optional)</label>
              <div class="input-group">
                <input class="form-control" id="barcode" name="barcode" placeholder="Leave blank to auto-generate">
                <button class="btn btn-outline-secondary" type="button" id="generateBarcodeBtn">Generate</button>
              </div>
            </div>
            <div class="col-md-3"><label class="form-label" for="pack_barcode">Pack barcode</label><input class="form-control" id="pack_barcode" name="pack_barcode" placeholder="Barcode on pack"></div>
            <div class="col-md-3"><label class="form-label" for="case_barcode">Carton barcode</label><input class="form-control" id="case_barcode" name="case_barcode" placeholder="Barcode on carton"></div>
            <div class="col-md-6">
              <label class="form-label" for="product_name">Product name</label>
              <input class="form-control" id="product_name" name="product_name" placeholder="Product name" required>
            </div>
            <div class="col-md-3"><label class="form-label" for="brand">Brand</label><input class="form-control" id="brand" name="brand" maxlength="120"></div>
            <div class="col-md-3"><label class="form-label" for="default_supplier_id">Default supplier</label><select class="form-select" id="default_supplier_id" name="default_supplier_id"><option value="">No default supplier</option><?php foreach($suppliers as $s): ?><option value="<?= (int)$s['id'] ?>"><?= htmlspecialchars($s['supplier_name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-3">
              <label class="form-label" for="category_id">Category</label>
              <select class="form-select" id="category_id" name="category_id" required>
                <option value="">Select category</option>
                <?php foreach($categories as $c): ?>
                  <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['category_name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="unit_id">Unit</label>
              <select class="form-select" id="unit_id" name="unit_id" required>
                <?php foreach($units as $u): ?>
                  <option value="<?= (int)$u['id'] ?>"><?= htmlspecialchars($u['unit_name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-2">
              <label class="form-label" for="cost_price">Supplier's price</label>
              <input class="form-control" id="cost_price" name="cost_price" type="number" step="0.01" placeholder="Supplier" value="0">
            </div>
            <div class="col-md-2">
              <label class="form-label" for="sell_price">Retail price</label>
              <input class="form-control" id="sell_price" name="sell_price" type="number" step="0.01" placeholder="Sell" value="0">
            </div>
            <div class="col-md-2"><label class="form-label" for="piece_price">Piece price</label><input class="form-control" id="piece_price" name="piece_price" type="number" min="0" step="0.01" value="0"></div>            <div class="col-md-2">
              <label class="form-label" for="markup_percent">Markup %</label>
              <div class="input-group"><input class="form-control" id="markup_percent" name="retail_markup" type="number" min="0" step="0.01" value="20"><span class="input-group-text">%</span></div>
              <div class="form-text">Suggested from supplier price</div>
            </div>
            <div class="col-md-2">
              <label class="form-label" for="wholesale_price">Wholesale price</label>
              <input class="form-control" id="wholesale_price" name="wholesale_price" type="number" step="0.01" placeholder="Wholesale" value="0">
            </div>
            <div class="col-md-2"><label class="form-label">Discounted retail</label><input class="form-control" name="discounted_retail_price" type="number" min="0" step="0.01" value="0"></div>
            <div class="col-md-2"><label class="form-label">Wholesale markup %</label><input class="form-control" name="wholesale_markup" type="number" min="0" step="0.01" value="10"></div>
            <div class="col-md-2"><label class="form-label">Case price</label><input class="form-control" name="case_price" type="number" min="0" step="0.01" value="0"></div>
            <div class="col-md-2"><label class="form-label">Pack price</label><input class="form-control" name="pack_price" type="number" min="0" step="0.01" value="0"></div>
            <div class="col-md-2"><label class="form-label">Pieces / pack</label><input class="form-control" name="pieces_per_pack" type="number" min="1" step="1" value="12"></div>
            <div class="col-md-2"><label class="form-label">Pieces / case</label><input class="form-control" name="pieces_per_case" type="number" min="1" step="1" value="48"></div>
            <div class="col-md-2"><label class="form-label">Min wholesale qty</label><input class="form-control" name="min_wholesale_qty" type="number" min="1" step="1" value="12"></div>            <div class="col-md-2">
              <label class="form-label" for="vat_rate">VAT %</label>
              <input class="form-control" id="vat_rate" name="vat_rate" type="number" step="0.01" placeholder="VAT%" value="0">
            </div>
            <div class="col-md-2">
              <label class="form-label" for="expiry_date">Expiry date</label>
              <input class="form-control" id="expiry_date" name="expiry_date" type="date">
            </div>
            <div class="col-md-12" id="pharmacy-options">
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="is_rx" value="1" id="rx">
                <label class="form-check-label" for="rx">RX required</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="is_regulated" value="1" id="reg">
                <label class="form-check-label" for="reg">Regulated</label>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="requires_batch" value="1" id="batch" checked>
                <label class="form-check-label" for="batch">Requires batch</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="track_expiry" value="1" id="exp" checked>
                <label class="form-check-label" for="exp">Track expiry</label>
              </div>
            </div>
            <div class="col-md-2">
              <label class="form-label" for="min_stock">Min stock</label>
              <input class="form-control" id="min_stock" name="min_stock" type="number" step="0.01" placeholder="Min stock" value="0">
            </div>
            <div class="col-md-2">
              <label class="form-label" for="reorder_level">Reorder level</label>
              <input class="form-control" id="reorder_level" name="reorder_level" type="number" step="0.01" placeholder="Reorder level" value="0">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button class="btn btn-primary">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="batchUploadModal" tabindex="-1" aria-labelledby="batchUploadModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="post" enctype="multipart/form-data" class="row g-2">
        <div class="modal-header">
          <h5 class="modal-title" id="batchUploadModalLabel">Batch Upload</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
          <input type="hidden" name="action" value="batch_upload">
          <div class="mb-2 text-muted small">Open the CSV in Excel, fill it in, then upload it here.</div>
          <div class="col-md-12">
            <label class="form-label" for="product_file">CSV file</label>
            <input class="form-control" id="product_file" name="product_file" type="file" accept=".csv,text/csv" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button class="btn btn-primary">Upload</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-header bg-white py-3"><h5 class="mb-0">Product catalog</h5><div class="small text-muted">Click a column heading to sort</div></div>
  <div class="table-responsive">
    <table class="table table-hover mb-0 product-table">
      <thead><tr>
        <th><?= sort_link('SKU','sku',$sort_key,$dir,$q,$category_filter,$expiry_filter) ?></th>
        <th><?= sort_link('Product','name',$sort_key,$dir,$q,$category_filter,$expiry_filter) ?></th>
        <th>Category</th><th>Supplier</th><th><?= sort_link('Unit','unit',$sort_key,$dir,$q,$category_filter,$expiry_filter) ?></th>
        <th class="text-end">Purchase</th><th class="text-end"><?= sort_link('Retail','sell',$sort_key,$dir,$q,$category_filter,$expiry_filter) ?></th>
        <th class="text-end">Piece</th><th class="text-end">Wholesale</th><th class="text-end">Pack / Carton</th>
        <th>Expiry / Reorder</th><th class="text-end"><?= sort_link('Stock','stock',$sort_key,$dir,$q,$category_filter,$expiry_filter) ?></th><th>Actions</th>
      </tr></thead>
      <tbody>
        <?php foreach($rows as $r): ?>
          <tr>
            <td><code><?= htmlspecialchars($r['sku']) ?></code></td>
            <td><div class="fw-semibold"><?= htmlspecialchars($r['product_name']) ?></div><div class="small text-muted"><?= htmlspecialchars($r['brand'] ?? 'No brand') ?></div><div class="mt-1"><?php if($r['is_rx']): ?><span class="badge bg-danger">RX</span><?php endif; ?><?php if($r['is_regulated']): ?><span class="badge bg-warning text-dark">REG</span><?php endif; ?></div></td>
            <td><?= htmlspecialchars($r['category_name'] ?? 'Uncategorized') ?></td>
            <td><?= htmlspecialchars($r['supplier_name'] ?? 'Not assigned') ?></td>
            <td><?= htmlspecialchars($r['unit_name']) ?></td>
            <td class="text-end">&#8369;<?= number_format((float)$r['cost_price'],2) ?></td>
            <td class="text-end">&#8369;<?= number_format((float)$r['sell_price'],2) ?></td>
            <td class="text-end">&#8369;<?= number_format((float)($r['piece_price'] ?: $r['sell_price']),2) ?></td>
            <td class="text-end">&#8369;<?= number_format((float)($r['wholesale_price'] ?? 0),2) ?></td>
            <td class="text-end"><div>Pack &#8369;<?= number_format((float)($r['pack_price'] ?? 0),2) ?></div><div class="small text-muted"><?= number_format((float)($r['pieces_per_pack'] ?? 1),0) ?> pcs/pack</div><div>Carton &#8369;<?= number_format((float)($r['case_price'] ?? 0),2) ?></div></td>
            <td><div><?= htmlspecialchars((string)($r['expiry_date'] ?? 'No expiry')) ?></div><div class="small text-muted">Reorder at <?= number_format((float)($r['reorder_level'] ?? 0),2) ?></div></td>
            <td class="text-end fw-semibold"><?= number_format((float)($r['stock_on_hand']??0),2) ?></td>
            <td><div class="d-flex flex-wrap gap-1"><a class="btn btn-sm btn-success" href="stockin.php?product_id=<?= (int)$r['id'] ?>" title="Receive stock"><i class="bi bi-box-arrow-in-down"></i></a><button
                type="button"
                class="btn btn-sm btn-outline-secondary"
                data-bs-toggle="modal"
                data-bs-target="#barcodeModal"
                data-barcode="<?= htmlspecialchars((string)($r['barcode'] ?? ''), ENT_QUOTES) ?>"
                data-sku="<?= htmlspecialchars((string)$r['sku'], ENT_QUOTES) ?>"
                data-name="<?= htmlspecialchars((string)$r['product_name'], ENT_QUOTES) ?>"
              >Barcode</button>
              <button
                type="button"
                class="btn btn-sm btn-outline-primary"
                data-bs-toggle="modal"
                data-bs-target="#editProductModal"
                data-id="<?= (int)$r['id'] ?>"
                data-sku="<?= htmlspecialchars($r['sku'], ENT_QUOTES) ?>"
                data-barcode="<?= htmlspecialchars($r['barcode'] ?? '', ENT_QUOTES) ?>"
                data-pack_barcode="<?= htmlspecialchars($r['pack_barcode'] ?? '', ENT_QUOTES) ?>"
                data-case_barcode="<?= htmlspecialchars($r['case_barcode'] ?? '', ENT_QUOTES) ?>"
                data-brand="<?= htmlspecialchars($r['brand'] ?? '', ENT_QUOTES) ?>"
                data-default_supplier_id="<?= (int)($r['default_supplier_id'] ?? 0) ?>"
                data-product_name="<?= htmlspecialchars($r['product_name'], ENT_QUOTES) ?>"
                data-category_id="<?= htmlspecialchars((string)($r['category_id'] ?? ''), ENT_QUOTES) ?>"
                data-unit_id="<?= (int)$r['unit_id'] ?>"
                data-cost_price="<?= htmlspecialchars((string)$r['cost_price'], ENT_QUOTES) ?>"
                data-sell_price="<?= htmlspecialchars((string)$r['sell_price'], ENT_QUOTES) ?>"
                data-piece_price="<?= htmlspecialchars((string)($r['piece_price'] ?? $r['sell_price']), ENT_QUOTES) ?>"
                data-wholesale_price="<?= htmlspecialchars((string)($r['wholesale_price'] ?? 0), ENT_QUOTES) ?>"
                data-discounted_retail_price="<?= htmlspecialchars((string)($r['discounted_retail_price'] ?? 0), ENT_QUOTES) ?>"
                data-wholesale_markup="<?= htmlspecialchars((string)($r['wholesale_markup'] ?? 10), ENT_QUOTES) ?>"
                data-case_price="<?= htmlspecialchars((string)($r['case_price'] ?? 0), ENT_QUOTES) ?>"
                data-pieces_per_pack="<?= htmlspecialchars((string)($r['pieces_per_pack'] ?? 1), ENT_QUOTES) ?>"
                data-pack_price="<?= htmlspecialchars((string)($r['pack_price'] ?? 0), ENT_QUOTES) ?>"
                data-pieces_per_case="<?= htmlspecialchars((string)($r['pieces_per_case'] ?? 1), ENT_QUOTES) ?>"
                data-min_wholesale_qty="<?= htmlspecialchars((string)($r['min_wholesale_qty'] ?? 12), ENT_QUOTES) ?>"                data-vat_rate="<?= htmlspecialchars((string)$r['vat_rate'], ENT_QUOTES) ?>"
                data-is_medicine="<?= (int)$r['is_medicine'] ?>"
                data-is_rx="<?= (int)$r['is_rx'] ?>"
                data-is_regulated="<?= (int)$r['is_regulated'] ?>"
                data-requires_batch="<?= (int)$r['requires_batch'] ?>"
                data-track_expiry="<?= (int)$r['track_expiry'] ?>"
                data-min_stock="<?= htmlspecialchars((string)$r['min_stock'], ENT_QUOTES) ?>"
                data-reorder_level="<?= htmlspecialchars((string)$r['reorder_level'], ENT_QUOTES) ?>"
                data-expiry_date="<?= htmlspecialchars((string)($r['expiry_date'] ?? ''), ENT_QUOTES) ?>"
              >Edit</button>
              <button
                type="button"
                class="btn btn-sm btn-outline-danger"
                data-bs-toggle="modal"
                data-bs-target="#deleteProductModal"
                data-id="<?= (int)$r['id'] ?>"
                data-name="<?= htmlspecialchars($r['product_name'], ENT_QUOTES) ?>"
              >Delete</button>
            </div></td>
          </tr>
        <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="13" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-2 d-block mb-2"></i>No products match your filters.</td></tr><?php endif; ?>
</tbody>
    </table>
  </div>
</div>

<div class="d-flex justify-content-between align-items-center mt-3">
  <div class="text-muted small">Page <?= (int)$page ?> of <?= (int)$total_pages ?> (<?= (int)$total_rows ?> items)</div>
  <div class="btn-group" role="group" aria-label="Product list pagination">
    <?php $prev_disabled = $page <= 1; ?>
    <?php $next_disabled = $page >= $total_pages; ?>
    <a class="btn btn-outline-primary btn-sm<?= $prev_disabled ? ' disabled' : '' ?>" href="<?= $prev_disabled ? '#' : htmlspecialchars(page_link($page - 1, $q, $sort_key, $dir, $category_filter, $expiry_filter)) ?>">ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¦ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â« Prev</a>
    <a class="btn btn-outline-primary btn-sm<?= $next_disabled ? ' disabled' : '' ?>" href="<?= $next_disabled ? '#' : htmlspecialchars(page_link($page + 1, $q, $sort_key, $dir, $category_filter, $expiry_filter)) ?>">Next ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¦ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â»</a>
  </div>
</div>

<div class="modal fade" id="barcodeModal" tabindex="-1" aria-labelledby="barcodeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="barcodeModalLabel">Barcode Preview</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <div class="fw-semibold mb-2" id="barcodeProductName">Product</div>
        <svg id="barcodeSvg" style="max-width:100%;height:110px;"></svg>
        <div class="text-muted small mt-2" id="barcodeValueText"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" id="barcodeSaveBtn">Save</button>
        <button type="button" class="btn btn-primary" id="barcodePrintBtn">Print</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="editProductModalLabel">Edit Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
          <input type="hidden" name="action" value="edit">
          <input type="hidden" name="id" id="edit_id">
          <div class="row g-2">
            <div class="col-md-3">
              <label class="form-label" for="edit_product_type">Product type</label>
              <select class="form-select" name="product_type" id="edit_product_type">
                <option value="pharmacy">Pharmacy</option>
                <option value="grocery">Grocery</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="edit_sku">SKU</label>
              <input class="form-control" id="edit_sku" name="sku" readonly>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="edit_barcode">Barcode (optional)</label>
              <div class="input-group">
                <input class="form-control" id="edit_barcode" name="barcode">
                <button class="btn btn-outline-secondary" type="button" id="editGenerateBarcodeBtn">Generate</button>
              </div>
            </div>
            <div class="col-md-3"><label class="form-label" for="edit_pack_barcode">Pack barcode</label><input class="form-control" id="edit_pack_barcode" name="pack_barcode"></div>
            <div class="col-md-3"><label class="form-label" for="edit_case_barcode">Carton barcode</label><input class="form-control" id="edit_case_barcode" name="case_barcode"></div>
            <div class="col-md-6">
              <label class="form-label" for="edit_product_name">Product name</label>
              <input class="form-control" id="edit_product_name" name="product_name" required>
            </div>
            <div class="col-md-3"><label class="form-label" for="edit_brand">Brand</label><input class="form-control" id="edit_brand" name="brand" maxlength="120"></div>
            <div class="col-md-3"><label class="form-label" for="edit_default_supplier_id">Default supplier</label><select class="form-select" id="edit_default_supplier_id" name="default_supplier_id"><option value="">No default supplier</option><?php foreach($suppliers as $s): ?><option value="<?= (int)$s['id'] ?>"><?= htmlspecialchars($s['supplier_name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-3">
              <label class="form-label" for="edit_category_id">Category</label>
              <select class="form-select" id="edit_category_id" name="category_id" required>
                <option value="">Select category</option>
                <?php foreach($categories as $c): ?>
                  <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['category_name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="edit_unit_id">Unit</label>
              <select class="form-select" id="edit_unit_id" name="unit_id" required>
                <?php foreach($units as $u): ?>
                  <option value="<?= (int)$u['id'] ?>"><?= htmlspecialchars($u['unit_name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-2">
              <label class="form-label" for="edit_cost_price">Supplier's price</label>
              <input class="form-control" id="edit_cost_price" name="cost_price" type="number" step="0.01">
            </div>
            <div class="col-md-2">
              <label class="form-label" for="edit_sell_price">Retail price</label>
              <input class="form-control" id="edit_sell_price" name="sell_price" type="number" step="0.01">
            </div>
            <div class="col-md-2"><label class="form-label" for="edit_piece_price">Piece price</label><input class="form-control" id="edit_piece_price" name="piece_price" type="number" min="0" step="0.01"></div>            <div class="col-md-2">
              <label class="form-label" for="edit_markup_percent">Markup %</label>
              <div class="input-group"><input class="form-control" id="edit_markup_percent" name="retail_markup" type="number" min="0" step="0.01" value="20"><span class="input-group-text">%</span></div>
              <div class="form-text">Editable price suggestion</div>
            </div>
            <div class="col-md-2">
              <label class="form-label" for="edit_wholesale_price">Wholesale price</label>
              <input class="form-control" id="edit_wholesale_price" name="wholesale_price" type="number" step="0.01">
            </div>
            <div class="col-md-2"><label class="form-label">Discounted retail</label><input class="form-control" id="edit_discounted_retail_price" name="discounted_retail_price" type="number" min="0" step="0.01"></div>
            <div class="col-md-2"><label class="form-label">Wholesale markup %</label><input class="form-control" id="edit_wholesale_markup" name="wholesale_markup" type="number" min="0" step="0.01"></div>
            <div class="col-md-2"><label class="form-label">Case price</label><input class="form-control" id="edit_case_price" name="case_price" type="number" min="0" step="0.01"></div>
            <div class="col-md-2"><label class="form-label">Pack price</label><input class="form-control" id="edit_pack_price" name="pack_price" type="number" min="0" step="0.01"></div>
            <div class="col-md-2"><label class="form-label">Pieces / pack</label><input class="form-control" id="edit_pieces_per_pack" name="pieces_per_pack" type="number" min="1" step="1"></div>
            <div class="col-md-2"><label class="form-label">Pieces / case</label><input class="form-control" id="edit_pieces_per_case" name="pieces_per_case" type="number" min="1" step="1"></div>
            <div class="col-md-2"><label class="form-label">Min wholesale qty</label><input class="form-control" id="edit_min_wholesale_qty" name="min_wholesale_qty" type="number" min="1" step="1"></div>            <div class="col-md-2">
              <label class="form-label" for="edit_vat_rate">VAT %</label>
              <input class="form-control" id="edit_vat_rate" name="vat_rate" type="number" step="0.01">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="edit_expiry_date">Expiry date</label>
              <input class="form-control" id="edit_expiry_date" name="expiry_date" type="date">
            </div>
            <div class="col-md-12" id="edit-pharmacy-options">
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="is_rx" value="1" id="edit_rx">
                <label class="form-check-label" for="edit_rx">RX required</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="is_regulated" value="1" id="edit_reg">
                <label class="form-check-label" for="edit_reg">Regulated</label>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="requires_batch" value="1" id="edit_batch">
                <label class="form-check-label" for="edit_batch">Requires batch</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="track_expiry" value="1" id="edit_exp">
                <label class="form-check-label" for="edit_exp">Track expiry</label>
              </div>
            </div>
            <div class="col-md-2">
              <label class="form-label" for="edit_min_stock">Min stock</label>
              <input class="form-control" id="edit_min_stock" name="min_stock" type="number" step="0.01">
            </div>
            <div class="col-md-2">
              <label class="form-label" for="edit_reorder_level">Reorder level</label>
              <input class="form-control" id="edit_reorder_level" name="reorder_level" type="number" step="0.01">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="deleteProductModal" tabindex="-1" aria-labelledby="deleteProductModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="deleteProductModalLabel">Delete Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" id="delete_id">
          <p class="mb-0">Remove <strong id="delete_name"></strong> from the product list?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button class="btn btn-danger">Delete</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script>
  (function () {
    var productFilterForm = document.getElementById('productFilterForm');
    var filterCategory = document.getElementById('filter_category');
    var filterExpiry = document.getElementById('filter_expiry');
    var typeSelect = document.getElementById('product_type');
    var skuInput = document.getElementById('sku');
    var productNameInput = document.getElementById('product_name');
    var categoryInput = document.getElementById('category_id');
    var barcodeInput = document.getElementById('barcode');
    var generateBarcodeBtn = document.getElementById('generateBarcodeBtn');
    var onlineLookupBtn = document.getElementById('onlineLookupBtn');
    var onlineLookupStatus = document.getElementById('onlineLookupStatus');
    var onlineProductQuery = document.getElementById('onlineProductQuery');
    var onlineProductSearchBtn = document.getElementById('onlineProductSearchBtn');
    var onlineProductResults = document.getElementById('onlineProductResults');
    var onlineProducts = [];
    var onlineSearchPanel = document.getElementById('onlineSearchPanel');
    var onlineProductSelected = document.getElementById('onlineProductSelected');
    var onlineSelectedName = document.getElementById('onlineSelectedName');
    var onlineSearchAgainBtn = document.getElementById('onlineSearchAgainBtn');
    var addProductFields = document.getElementById('addProductFields');
    var addCostInput = document.getElementById('cost_price');
    var addSellInput = document.getElementById('sell_price');
    var addMarkupInput = document.getElementById('markup_percent');
    var editCostPriceInput = document.getElementById('edit_cost_price');
    var editSellPriceInput = document.getElementById('edit_sell_price');
    var editMarkupInput = document.getElementById('edit_markup_percent');
    var pharmacyOptions = document.getElementById('pharmacy-options');
    var editTypeSelect = document.getElementById('edit_product_type');
    var editSkuInput = document.getElementById('edit_sku');
    var editBarcodeInput = document.getElementById('edit_barcode');
    var editGenerateBarcodeBtn = document.getElementById('editGenerateBarcodeBtn');
    var editPharmacyOptions = document.getElementById('edit-pharmacy-options');
    var barcodeModal = document.getElementById('barcodeModal');
    var barcodeSvg = document.getElementById('barcodeSvg');
    var barcodeValueText = document.getElementById('barcodeValueText');
    var barcodeProductName = document.getElementById('barcodeProductName');
    var barcodeSaveBtn = document.getElementById('barcodeSaveBtn');
    var barcodePrintBtn = document.getElementById('barcodePrintBtn');
    var currentBarcodeValue = '';

    var suggestedPrice = function (cost, markup) {
      cost = Number(cost) || 0; markup = Number(markup) || 0;
      return Math.round((cost * (1 + markup / 100) + Number.EPSILON) * 100) / 100;
    };
    var bindMarkupCalculator = function (costInput, markupInput, sellInput) {
      if (!costInput || !markupInput || !sellInput) return;
      var updateSell = function () { sellInput.value = suggestedPrice(costInput.value, markupInput.value).toFixed(2); };
      var updateMarkup = function () {
        var cost = Number(costInput.value) || 0, sell = Number(sellInput.value) || 0;
        if (cost > 0) markupInput.value = Math.max(0, ((sell - cost) / cost) * 100).toFixed(2);
      };
      costInput.addEventListener('input', updateSell);
      markupInput.addEventListener('input', updateSell);
      sellInput.addEventListener('input', updateMarkup);
    };
    bindMarkupCalculator(addCostInput, addMarkupInput, addSellInput);
    bindMarkupCalculator(editCostPriceInput, editMarkupInput, editSellPriceInput);
    if (productFilterForm && filterCategory) {
      filterCategory.addEventListener('change', function () {
        productFilterForm.submit();
      });
    }
    if (productFilterForm && filterExpiry) {
      filterExpiry.addEventListener('change', function () {
        productFilterForm.submit();
      });
    }

    var cleanToken = function (value) {
      return (value || '').toUpperCase().replace(/[^A-Za-z0-9]/g, '');
    };
    var getCategoryText = function (selectEl) {
      if (!selectEl || !selectEl.options || selectEl.selectedIndex < 0) return '';
      return selectEl.options[selectEl.selectedIndex].text || '';
    };
    var buildSkuFromCategoryBarcode = function (categoryTextValue, barcodeValue) {
      var cat = cleanToken(categoryTextValue).slice(0, 16) || 'GEN';
      var code = cleanBarcode(barcodeValue);
      if (!code) return '';
      return cat + '-' + code;
    };
    var syncAddSku = function () {
      if (!skuInput) return;
      skuInput.value = buildSkuFromCategoryBarcode(getCategoryText(categoryInput), barcodeInput ? barcodeInput.value : '');
    };

    var cleanBarcode = function (value) {
      return (value || '').replace(/[^A-Za-z0-9]/g, '');
    };
    var makeBarcode = function () {
      var d = new Date();
      var pad = function (v, n) { return String(v).padStart(n, '0'); };
      var stamp = String(d.getFullYear()) + pad(d.getMonth() + 1, 2) + pad(d.getDate(), 2) + pad(d.getHours(), 2) + pad(d.getMinutes(), 2) + pad(d.getSeconds(), 2);
      var suffix = pad(Math.floor(Math.random() * 100), 2);
      return stamp + suffix;
    };
    var renderBarcode = function (value) {
      if (!barcodeSvg) return;
      var v = String(value || '').trim();
      if (!v) {
        barcodeSvg.innerHTML = '';
        return;
      }
      if (window.JsBarcode) {
        window.JsBarcode(barcodeSvg, v, {
          format: 'CODE128',
          lineColor: '#111111',
          width: 2,
          height: 68,
          displayValue: true,
          fontSize: 14,
          margin: 8
        });
      } else {
        barcodeSvg.innerHTML = '';
      }
    };
    var downloadSvg = function (svgEl, filename) {
      if (!svgEl) return;
      var data = new XMLSerializer().serializeToString(svgEl);
      var blob = new Blob([data], { type: 'image/svg+xml;charset=utf-8' });
      var url = URL.createObjectURL(blob);
      var a = document.createElement('a');
      a.href = url;
      a.download = filename;
      document.body.appendChild(a);
      a.click();
      a.remove();
      URL.revokeObjectURL(url);
    };
    var printBarcode = function (name, value, svgEl) {
      if (!svgEl) return;
      var win = window.open('', '_blank', 'width=420,height=520,noopener,noreferrer');
      if (!win) return;
      var safeName = (name || 'Product').replace(/</g, '&lt;').replace(/>/g, '&gt;');
      var safeValue = (value || '').replace(/</g, '&lt;').replace(/>/g, '&gt;');
      win.document.write(
        '<!doctype html><html><head><title>Print Barcode</title><style>' +
        'body{font-family:Arial,sans-serif;margin:20px;text-align:center;}' +
        '.name{font-weight:700;margin-bottom:8px;}.val{margin-top:8px;font-size:12px;color:#555;}' +
        '</style></head><body><div class="name">' + safeName + '</div>' +
        svgEl.outerHTML + '<div class="val">' + safeValue + '</div></body></html>'
      );
      win.document.close();
      win.focus();
      win.print();
    };
    var syncSku = function (categoryEl, barcodeEl, skuEl) {
      if (!categoryEl || !barcodeEl || !skuEl) return;
      skuEl.value = buildSkuFromCategoryBarcode(getCategoryText(categoryEl), barcodeEl.value);
    };

    var toggleOptions = function (selectEl, optionsEl) {
      if (!selectEl || !optionsEl) return;
      var isPharmacy = selectEl.value === 'pharmacy';
      optionsEl.style.display = isPharmacy ? '' : 'none';
      var inputs = optionsEl.querySelectorAll('input');
      inputs.forEach(function (el) {
        el.disabled = !isPharmacy;
        if (!isPharmacy) {
          el.checked = false;
        }
      });
    };

    if (typeSelect) {
      typeSelect.addEventListener('change', function () {
        toggleOptions(typeSelect, pharmacyOptions);
      });
      toggleOptions(typeSelect, pharmacyOptions);
      syncAddSku();
    }

    if (categoryInput) {
      categoryInput.addEventListener('change', syncAddSku);
    }
    if (barcodeInput) {
      barcodeInput.addEventListener('input', syncAddSku);
    }
    if (generateBarcodeBtn && barcodeInput) {
      generateBarcodeBtn.addEventListener('click', function () {
        barcodeInput.value = makeBarcode();
        barcodeInput.dispatchEvent(new Event('input'));
      });
    }

    var escapeHtml = function (value) {
      return String(value || '').replace(/[&<>"']/g, function (c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]; });
    };
    var applyOnlineProduct = function (product) {
      if (!product) return;
      barcodeInput.value = product.barcode || barcodeInput.value;
      if (product.name) productNameInput.value = product.name;
      var searchable = ((product.categories || '') + ' ' + (product.category_tags || []).join(' ')).toLowerCase();
      if (categoryInput && searchable) {
        Array.from(categoryInput.options).some(function (option) {
          var label = String(option.textContent || '').trim().toLowerCase();
          if (label && searchable.indexOf(label) !== -1) { categoryInput.value = option.value; return true; }
          return false;
        });
      }
      syncAddSku();
      onlineProductResults.innerHTML = '';
      onlineSearchPanel.classList.add('d-none');
      onlineProductSelected.classList.remove('d-none');
      onlineProductSelected.classList.add('d-flex');
      onlineSelectedName.textContent = product.name || 'Product selected';
      setTimeout(function () {
        addProductFields.scrollIntoView({behavior:'smooth', block:'start'});
        if (categoryInput && !categoryInput.value) categoryInput.focus(); else if (addCostInput) addCostInput.focus();
      }, 150);
    };
    var renderOnlineProducts = function (products) {
      onlineProductResults.innerHTML = '';
      if (!products.length) {
        onlineLookupStatus.className = 'small mt-2 text-warning';
        onlineLookupStatus.textContent = 'No matching products found online.';
        return;
      }
      onlineLookupStatus.className = 'small mt-2 text-muted';
      onlineLookupStatus.textContent = products.length + ' result' + (products.length === 1 ? '' : 's') + ' found. Choose a product below.';
      products.forEach(function (product, index) {
        var image = product.image ? '<img src="' + escapeHtml(product.image) + '" alt="" class="rounded border" style="width:64px;height:64px;object-fit:contain;background:#fff">' : '<div class="rounded border bg-white d-flex align-items-center justify-content-center text-muted" style="width:64px;height:64px"><i class="bi bi-box"></i></div>';
        var details = [product.brand, product.size].filter(Boolean).map(escapeHtml).join(' ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¦ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â· ');
        var category = escapeHtml(product.categories || 'Category not provided');
        var html = '<div class="col-md-6"><div class="card h-100"><div class="card-body p-2 d-flex gap-2">' + image + '<div class="flex-grow-1 min-width-0"><div class="fw-semibold">' + escapeHtml(product.name || 'Unnamed product') + '</div><div class="small text-muted">' + (details || 'Brand/size not provided') + '</div><div class="small text-truncate" title="' + category + '">' + category + '</div><div class="small text-muted">Barcode: ' + escapeHtml(product.barcode || 'ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¦ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â') + '</div><button type="button" class="btn btn-sm btn-outline-primary mt-1 useOnlineProduct" data-index="' + index + '">Use Product</button></div></div></div></div>';
        onlineProductResults.insertAdjacentHTML('beforeend', html);
      });
    };
    var searchOnlineProducts = async function (query) {
      query = String(query || '').trim();
      if (!query) { onlineLookupStatus.className='small mt-2 text-danger'; onlineLookupStatus.textContent='Enter a product name, category, or barcode.'; onlineProductQuery.focus(); return; }
      onlineProductSearchBtn.disabled = true; if (onlineLookupBtn) onlineLookupBtn.disabled = true;
      onlineLookupStatus.className='small mt-2 text-muted'; onlineLookupStatus.textContent='Searching onlineÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¦ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Â ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¦'; onlineProductResults.innerHTML='';
      try {
        var response=await fetch('products.php?action=online_lookup&q='+encodeURIComponent(query),{headers:{'Accept':'application/json'}});var data=await response.json();
        if(!response.ok||!data.ok)throw new Error(data.message||'Product lookup failed.');onlineProducts=data.products||[];renderOnlineProducts(onlineProducts);
      } catch(error) { onlineLookupStatus.className='small mt-2 text-danger';onlineLookupStatus.textContent=error.message||'Unable to search online.'; }
      finally { onlineProductSearchBtn.disabled=false;if(onlineLookupBtn)onlineLookupBtn.disabled=false; }
    };
    if (onlineSearchAgainBtn) onlineSearchAgainBtn.addEventListener('click',function(){
      onlineProductSelected.classList.add('d-none'); onlineProductSelected.classList.remove('d-flex');
      onlineSearchPanel.classList.remove('d-none'); onlineProductQuery.focus();
    });
    var addProductModal = document.getElementById('addProductModal');
    if (addProductModal) addProductModal.addEventListener('show.bs.modal',function(){
      onlineProductSelected.classList.add('d-none'); onlineProductSelected.classList.remove('d-flex'); onlineSearchPanel.classList.remove('d-none');
    });    if (onlineProductSearchBtn) onlineProductSearchBtn.addEventListener('click',function(){searchOnlineProducts(onlineProductQuery.value);});
    if (onlineProductQuery) onlineProductQuery.addEventListener('keydown',function(e){if(e.key==='Enter'){e.preventDefault();searchOnlineProducts(onlineProductQuery.value);}});
    if (onlineLookupBtn && barcodeInput) onlineLookupBtn.addEventListener('click',function(){onlineProductQuery.value=barcodeInput.value;searchOnlineProducts(barcodeInput.value);});
    if (onlineProductResults) onlineProductResults.addEventListener('click',function(e){var button=e.target.closest('.useOnlineProduct');if(button)applyOnlineProduct(onlineProducts[Number(button.dataset.index)]);});
    if (editTypeSelect) {
      editTypeSelect.addEventListener('change', function () {
        toggleOptions(editTypeSelect, editPharmacyOptions);
        syncSku(document.getElementById('edit_category_id'), editBarcodeInput, editSkuInput);
      });
    }
    if (editBarcodeInput) {
      editBarcodeInput.addEventListener('input', function () {
        syncSku(document.getElementById('edit_category_id'), editBarcodeInput, editSkuInput);
      });
    }
    var editCategoryInput = document.getElementById('edit_category_id');
    if (editCategoryInput) {
      editCategoryInput.addEventListener('change', function () {
        syncSku(editCategoryInput, editBarcodeInput, editSkuInput);
      });
    }
    if (editGenerateBarcodeBtn && editBarcodeInput) {
      editGenerateBarcodeBtn.addEventListener('click', function () {
        editBarcodeInput.value = makeBarcode();
        editBarcodeInput.dispatchEvent(new Event('input'));
      });
    }

    var editModal = document.getElementById('editProductModal');
    if (editModal) {
      editModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        if (!button) return;
        document.getElementById('edit_id').value = button.getAttribute('data-id') || '';
        document.getElementById('edit_barcode').value = button.getAttribute('data-barcode') || '';
        document.getElementById('edit_pack_barcode').value = button.getAttribute('data-pack_barcode') || '';
        document.getElementById('edit_case_barcode').value = button.getAttribute('data-case_barcode') || '';
        document.getElementById('edit_product_name').value = button.getAttribute('data-product_name') || '';
        document.getElementById('edit_brand').value = button.getAttribute('data-brand') || '';
        document.getElementById('edit_default_supplier_id').value = button.getAttribute('data-default_supplier_id') || '';
        document.getElementById('edit_category_id').value = button.getAttribute('data-category_id') || '';
        document.getElementById('edit_unit_id').value = button.getAttribute('data-unit_id') || '';
        document.getElementById('edit_cost_price').value = button.getAttribute('data-cost_price') || '0';
        document.getElementById('edit_sell_price').value = button.getAttribute('data-sell_price') || '0';
        document.getElementById('edit_piece_price').value = button.getAttribute('data-piece_price') || button.getAttribute('data-sell_price') || '0';
        var editCost = Number(document.getElementById('edit_cost_price').value) || 0;
        var editSell = Number(document.getElementById('edit_sell_price').value) || 0;
        document.getElementById('edit_markup_percent').value = editCost > 0 ? Math.max(0, ((editSell - editCost) / editCost) * 100).toFixed(2) : '20';
        document.getElementById('edit_wholesale_price').value = button.getAttribute('data-wholesale_price') || '0';
        document.getElementById('edit_vat_rate').value = button.getAttribute('data-vat_rate') || '0';
        ['discounted_retail_price','wholesale_markup','case_price','pack_price','pieces_per_pack','pieces_per_case','min_wholesale_qty'].forEach(function (field) {
          var defaults={wholesale_markup:'10',pieces_per_pack:'1',pieces_per_case:'1',min_wholesale_qty:'12'};
          document.getElementById('edit_'+field).value=button.getAttribute('data-'+field)||defaults[field]||'0';
        });
        document.getElementById('edit_min_stock').value = button.getAttribute('data-min_stock') || '0';
        document.getElementById('edit_reorder_level').value = button.getAttribute('data-reorder_level') || '0';
        document.getElementById('edit_expiry_date').value = button.getAttribute('data-expiry_date') || '';

        var isMedicine = button.getAttribute('data-is_medicine') === '1';
        editTypeSelect.value = isMedicine ? 'pharmacy' : 'grocery';
        document.getElementById('edit_rx').checked = button.getAttribute('data-is_rx') === '1';
        document.getElementById('edit_reg').checked = button.getAttribute('data-is_regulated') === '1';
        document.getElementById('edit_batch').checked = button.getAttribute('data-requires_batch') === '1';
        document.getElementById('edit_exp').checked = button.getAttribute('data-track_expiry') === '1';
        toggleOptions(editTypeSelect, editPharmacyOptions);
        syncSku(document.getElementById('edit_category_id'), editBarcodeInput, editSkuInput);
      });
    }

    var deleteModal = document.getElementById('deleteProductModal');
    if (deleteModal) {
      deleteModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        if (!button) return;
        document.getElementById('delete_id').value = button.getAttribute('data-id') || '';
        document.getElementById('delete_name').textContent = button.getAttribute('data-name') || 'this product';
      });
    }

    if (barcodeModal) {
      barcodeModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        if (!button) return;
        var rawBarcode = String(button.getAttribute('data-barcode') || '').trim();
        var fallbackSku = String(button.getAttribute('data-sku') || '').trim();
        var productName = String(button.getAttribute('data-name') || 'Product');
        currentBarcodeValue = rawBarcode !== '' ? rawBarcode : fallbackSku;
        if (barcodeProductName) barcodeProductName.textContent = productName;
        if (barcodeValueText) {
          barcodeValueText.textContent = currentBarcodeValue !== '' ? currentBarcodeValue : 'No barcode available';
        }
        renderBarcode(currentBarcodeValue);
      });
    }
    if (barcodeSaveBtn) {
      barcodeSaveBtn.addEventListener('click', function () {
        var val = currentBarcodeValue || 'barcode';
        downloadSvg(barcodeSvg, 'barcode-' + val + '.svg');
      });
    }
    if (barcodePrintBtn) {
      barcodePrintBtn.addEventListener('click', function () {
        var name = barcodeProductName ? barcodeProductName.textContent : 'Product';
        printBarcode(name, currentBarcodeValue, barcodeSvg);
      });
    }
  })();
</script>

<?php include "_footer.php"; ?>


