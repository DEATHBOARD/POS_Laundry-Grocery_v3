<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/audit.php');
require_once(__DIR__ . '/../lib/inventory.php');
require_once(__DIR__ . '/../lib/pricing.php');
require_once(__DIR__ . '/../lib/commerce.php');
require_login();
ensure_pricing_schema($pdo);
ensure_commerce_schema($pdo);
$can_adjust_price = ($_SESSION['role'] ?? '') === 'admin';

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = []; // product_id => qty
if (!isset($_SESSION['shortage_overrides']) || !is_array($_SESSION['shortage_overrides'])) $_SESSION['shortage_overrides'] = [];
$err=null; $ok=null; $checkout_invoice_for_receipt=null; $checkout_should_open_drawer=false;
$auto_print_receipt = true;

try {
  $stmt_cfg = $pdo->prepare("SELECT value FROM app_settings WHERE name='auto_print_receipt' LIMIT 1");
  $stmt_cfg->execute();
  $cfg_val = $stmt_cfg->fetchColumn();
  if ($cfg_val !== false) {
    $auto_print_receipt = ((string)$cfg_val) === '1';
  }
} catch (Throwable $e) {
  $auto_print_receipt = true;
}

// Restock request tracking for insufficient-stock approvals/reporting.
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

function normalize_cart(array $cart): array {
  $out = [];
  foreach ($cart as $pid => $item) {
    if (is_array($item)) {
      $qty = isset($item['qty']) ? (float)$item['qty'] : 0.0;
      $discount = isset($item['discount']) ? (float)$item['discount'] : 0.0;
      $unit_price = array_key_exists('unit_price', $item) && $item['unit_price'] !== null ? (float)$item['unit_price'] : null;
      $sale_unit = in_array(($item['sale_unit'] ?? 'PIECE'), ['PIECE','PACK','BOX','CASE'], true) ? $item['sale_unit'] : 'PIECE';
      $multiplier = max(1.0, (float)($item['unit_multiplier'] ?? 1));
      $pricing_tier = (string)($item['pricing_tier'] ?? 'RETAIL');
      $out[(int)$pid] = ['qty'=>$qty,'discount'=>$discount,'unit_price'=>$unit_price,'sale_unit'=>$sale_unit,'unit_multiplier'=>$multiplier,'pricing_tier'=>$pricing_tier];
    } else {
      $out[(int)$pid] = ['qty'=>(float)$item,'discount'=>0.0,'unit_price'=>null,'sale_unit'=>'PIECE','unit_multiplier'=>1.0,'pricing_tier'=>'RETAIL'];
    }
  }
  return $out;
}

function load_product(PDO $pdo, string $code) {
  return commerce_find_by_code($pdo, $code);
}

function has_wholesale_price_column(PDO $pdo): bool {
  static $has_col = null;
  if ($has_col !== null) return $has_col;
  try {
    $stmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'wholesale_price'");
    $has_col = (bool)$stmt->fetch();
  } catch (Throwable $e) {
    $has_col = false;
  }
  return $has_col;
}

function sale_unit_price(array $product, bool $use_wholesale, bool $has_wholesale_price): float {
  $sell = (float)($product['sell_price'] ?? 0);
  if (!$use_wholesale || !$has_wholesale_price) {
    return $sell;
  }
  $wholesale = (float)($product['wholesale_price'] ?? 0);
  return $wholesale > 0 ? $wholesale : $sell;
}

function get_or_create_shortage_batch(PDO $pdo, int $product_id, float $unit_cost): int {
  $stmt = $pdo->prepare("SELECT id FROM inventory_batches WHERE product_id=? ORDER BY id ASC LIMIT 1");
  $stmt->execute([$product_id]);
  $batch_id = (int)($stmt->fetchColumn() ?: 0);
  if ($batch_id > 0) {
    return $batch_id;
  }
  $batch_no = 'SHORTAGE-' . date('YmdHis') . '-' . $product_id;
  $ins = $pdo->prepare("INSERT INTO inventory_batches(product_id,supplier_id,batch_no,expiry_date,purchase_date,qty_received,qty_on_hand,unit_cost) VALUES (?,?,?,?,?,?,?,?)");
  $ins->execute([$product_id, null, $batch_no, null, date('Y-m-d'), 0.0, 0.0, $unit_cost]);
  return (int)$pdo->lastInsertId();
}

$use_wholesale = !empty($_POST['use_wholesale']);
$is_credit_txn = !empty($_POST['is_credit_txn']);
$has_wholesale_price = has_wholesale_price_column($pdo);
$customer_name_input = trim((string)($_POST['customer_name'] ?? ''));
$selected_payment_method = strtoupper(trim((string)($_POST['payment_method'] ?? 'CASH')));
if (!in_array($selected_payment_method, ['CASH','GCASH','MAYA','CARD','BANK_TRANSFER','MIXED'], true)) {
  $selected_payment_method = 'CASH';
}

$pdo->exec("
  CREATE TABLE IF NOT EXISTS customers (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    full_name VARCHAR(150) NOT NULL,
    phone VARCHAR(50) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    birthdate DATE DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_customer_name (full_name)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
");

$customer_suggestions = [];
try {
  $customer_suggestions = $pdo->query("SELECT full_name FROM customers ORDER BY full_name ASC LIMIT 300")->fetchAll();
} catch (Throwable $e) {
  $customer_suggestions = [];
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check();
  $action=$_POST['action'] ?? '';
  try{
    if($action==='add'){
      $_SESSION['cart'] = normalize_cart($_SESSION['cart']);
      $code=trim($_POST['code']??'');
      $entered_qty=(float)($_POST['qty']??1); $sale_unit=strtoupper(trim((string)($_POST['sale_unit']??'PIECE')));
      if($code==='') throw new Exception("Enter barcode or SKU."); if($entered_qty<=0) throw new Exception("Quantity must be greater than zero.");
      $p=load_product($pdo,$code); if(!$p) throw new Exception("Product not found."); $sale_unit=(string)($p['_scan_unit']??$sale_unit);
      $pid=(int)$p['id']; $multiplier=commerce_multiplier($p,$sale_unit); $piece_qty=$entered_qty*$multiplier;
      if(!isset($_SESSION['cart'][$pid]))$_SESSION['cart'][$pid]=['qty'=>0.0,'discount'=>0.0,'unit_price'=>null,'sale_unit'=>$sale_unit,'unit_multiplier'=>$multiplier,'pricing_tier'=>'RETAIL'];
      $_SESSION['cart'][$pid]['qty']+=$piece_qty; $_SESSION['cart'][$pid]['sale_unit']=$sale_unit; $_SESSION['cart'][$pid]['unit_multiplier']=$multiplier; $_SESSION['cart'][$pid]['unit_price']=null;
    }
    if($action==='setline'){
      $_SESSION['cart'] = normalize_cart($_SESSION['cart']);
      $pid=(int)$_POST['pid'];
      if (isset($_POST['delete'])) {
        unset($_SESSION['cart'][$pid]);
        unset($_SESSION['shortage_overrides'][$pid]);
      } else {
      $entered_qty=(float)$_POST['qty']; $sale_unit=strtoupper(trim((string)($_POST['sale_unit']??'PIECE')));
      $pedit=$pdo->prepare('SELECT * FROM products WHERE id=?'); $pedit->execute([$pid]); $editProduct=$pedit->fetch();
      $multiplier=$editProduct?commerce_multiplier($editProduct,$sale_unit):1.0; $qty=$entered_qty*$multiplier;
      $discount=(float)($_POST['discount'] ?? 0);
      $unit_price=$can_adjust_price&&isset($_POST['unit_price'])&&$_POST['unit_price']!==''?round((float)$_POST['unit_price'],2):null;
      if($unit_price!==null&&$unit_price<0) throw new Exception('Price cannot be negative.');
      if($qty<=0) {
        unset($_SESSION['cart'][$pid]);
        unset($_SESSION['shortage_overrides'][$pid]);
      } else {
        $_SESSION['cart'][$pid] = ['qty'=>$qty,'discount'=>max(0.0,$discount),'unit_price'=>$unit_price,'sale_unit'=>$sale_unit,'unit_multiplier'=>$multiplier,'pricing_tier'=>'RETAIL'];
      }
      }
    }
    if($action==='clear'){
      $_SESSION['cart']=[];
      $_SESSION['shortage_overrides']=[];
    }

    if($action==='checkout'){
      // Build sale with strict checks. If RX/REG items exist -> require pharmacist approval before finalizing.
      $cart=normalize_cart($_SESSION['cart']);
      if(!$cart) throw new Exception("Cart is empty.");

      $use_wholesale = !empty($_POST['use_wholesale']);
      $is_credit_txn = !empty($_POST['is_credit_txn']);
      $customer_name_input = trim((string)($_POST['customer_name'] ?? ''));
      if ($is_credit_txn && $customer_name_input === '') {
        throw new Exception("Customer name is required for credit transactions.");
      }
      $payment_method = strtoupper(trim((string)($_POST['payment_method'] ?? 'CASH')));
      $allowed_methods = ['CASH','GCASH','MAYA','CARD','BANK_TRANSFER','MIXED'];
      if (!in_array($payment_method, $allowed_methods, true)) {
        throw new Exception("Invalid payment method.");
      }
      $payment_ref = trim((string)($_POST['payment_ref'] ?? ''));
      $payment_provider = null;
      $cash_amount = 0.0;
      $cashless_amount = 0.0;
      if (!$is_credit_txn) {
        if ($payment_method === 'MIXED') {
          $cashless_method = strtoupper(trim((string)($_POST['cashless_method'] ?? '')));
          $allowed_cashless = ['GCASH','MAYA','CARD','BANK_TRANSFER'];
          if (!in_array($cashless_method, $allowed_cashless, true)) {
            throw new Exception("Select a cashless method for mixed payments.");
          }
          $payment_provider = $cashless_method;
          $cash_amount = (float)($_POST['cash_amount'] ?? 0);
          $cashless_amount = (float)($_POST['cashless_amount'] ?? 0);
          if ($cash_amount <= 0 || $cashless_amount <= 0) {
            throw new Exception("Enter both cash and cashless amounts for mixed payment.");
          }
          if ($payment_ref === '') {
            throw new Exception("Reference is required for cashless payment.");
          }
        } elseif ($payment_method !== 'CASH') {
          $payment_provider = $payment_method;
          if ($payment_ref === '') {
            throw new Exception("Reference is required for cashless payment.");
          }
        }
      } else {
        $payment_provider = $payment_method === 'CASH' ? null : $payment_method;
        $cash_amount = 0.0; $cashless_amount = 0.0;
      }

      $customer_price_level='AUTO';
      if($customer_name_input!==''){$levelStmt=$pdo->prepare('SELECT price_level FROM customers WHERE full_name=? ORDER BY id DESC LIMIT 1');$levelStmt->execute([$customer_name_input]);$customer_price_level=(string)($levelStmt->fetchColumn()?:'AUTO');}
      if($use_wholesale)$customer_price_level='WHOLESALE';
      // Determine if approval needed
      $ids=array_keys($cart);
      $in = implode(',', array_fill(0,count($ids),'?'));
      $price_select = $has_wholesale_price ? ", wholesale_price" : ", NULL AS wholesale_price";
      $stmt=$pdo->prepare("SELECT products.* {$price_select} FROM products WHERE id IN ($in)");
      $stmt->execute($ids);
      $prods=$stmt->fetchAll();
      $needApproval=false;
      foreach($prods as $p){
        if((int)$p['is_rx']===1 || (int)$p['is_regulated']===1){ $needApproval=true; break; }
      }
      if($needApproval && empty($_SESSION['pharma_approved'])){
        throw new Exception("Pharmacist approval required for RX/regulated items. Go to Approvals tab and approve this sale.");
      }

      $pdo->beginTransaction();
      $customer_id = null;
      if ($customer_name_input !== '') {
        $cstmt = $pdo->prepare("SELECT id FROM customers WHERE full_name = ? ORDER BY id DESC LIMIT 1");
        $cstmt->execute([$customer_name_input]);
        $customer_id = (int)($cstmt->fetchColumn() ?: 0);
        if ($customer_id <= 0) {
          $cins = $pdo->prepare("INSERT INTO customers(full_name) VALUES (?)");
          $cins->execute([$customer_name_input]);
          $customer_id = (int)$pdo->lastInsertId();
        }
      }

      // Create sale
      $invoice="INV".date('YmdHis').random_int(100,999);
      $cashier=(int)($_SESSION['uid']??0);
      $amount_paid_input = $is_credit_txn
        ? max(0.0,(float)($_POST['amount_paid'] ?? 0))
        : ($payment_method === 'MIXED'
          ? ($cash_amount + $cashless_amount)
          : (float)($_POST['amount_paid'] ?? 0));
      if (!$is_credit_txn) {
        if ($payment_method === 'CASH') {
          $cash_amount = $amount_paid_input;
          $cashless_amount = 0.0;
        } elseif ($payment_method !== 'MIXED') {
          $cash_amount = 0.0;
          $cashless_amount = $amount_paid_input;
        }
      } else {
        $cash_amount = 0.0;
        $cashless_amount = 0.0;
      }
      $sale_status = $is_credit_txn ? 'OPEN' : 'PAID';
      try {
        $pdo->prepare("INSERT INTO sales(invoice_no, cashier_id, status, payment_method, amount_paid, change_amount, payment_provider, payment_ref, cash_amount, cashless_amount)
                       VALUES (?,?,?,?,?,?,?,?,?,?)")
            ->execute([
              $invoice,
              $cashier,
              $sale_status,
              $payment_method,
              $amount_paid_input,
              0.00,
              $payment_provider,
              $payment_ref !== '' ? $payment_ref : null,
              $cash_amount,
              $cashless_amount
            ]);
      } catch (PDOException $e) {
        if ((int)($e->errorInfo[1] ?? 0) === 1054) {
          $pdo->prepare("INSERT INTO sales(invoice_no, cashier_id, status, payment_method, amount_paid, change_amount) VALUES (?,?,?,?,?,?)")
              ->execute([$invoice,$cashier,$sale_status, $payment_method, $amount_paid_input, 0.00]);
        } else {
          throw $e;
        }
      }
      $sale_id=(int)$pdo->lastInsertId();
      if (!empty($customer_id)) {
        try {
          $pdo->prepare("UPDATE sales SET customer_id=? WHERE id=?")->execute([$customer_id, $sale_id]);
        } catch (PDOException $e) {
          if ((int)($e->errorInfo[1] ?? 0) !== 1054) {
            throw $e;
          }
        }
      }

      $subtotal=0; $vat_total=0; $discount_total=0; $sale_has_wholesale=false;

      foreach($prods as $p){
        $pid=(int)$p['id'];
        $qty=(float)$cart[$pid]['qty'];
        $sale_unit=(string)($cart[$pid]['sale_unit']??'PIECE'); $multiplier=max(1.0,(float)($cart[$pid]['unit_multiplier']??1));
        $auto=commerce_auto_price($p,$qty,$sale_unit,$customer_price_level);
        $unit=$cart[$pid]['unit_price']!==null?(float)$cart[$pid]['unit_price']:(float)$auto['price']; $pricing_tier=$cart[$pid]['unit_price']!==null?'MANUAL':$auto['tier'];
        if(in_array($pricing_tier,['WHOLESALE','CASE'],true))$sale_has_wholesale=true;
        $vat_rate=(float)$p['vat_rate'];
        $line_before=$qty*$unit;
        $item_discount = (float)($cart[$pid]['discount'] ?? 0);
        if ($item_discount < 0) $item_discount = 0;
        if ($item_discount > $line_before) $item_discount = $line_before;
        $line_after = $line_before - $item_discount;
        $vat = $vat_rate>0 ? ($line_after*($vat_rate/100.0)) : 0.0;

        // Lock and deduct real stock using FEFO. Checkout stops when stock is insufficient.
        $picked = fefo_pick_batches($pdo, $pid, $qty);

        foreach($picked as $pick){
          $bid=(int)$pick['batch_id'];
          $qpick=(float)$pick['qty'];
          $pick_line_before = $qpick * $unit;
          $batch_discount = $line_before > 0 ? ($item_discount * ($pick_line_before / $line_before)) : 0.0;
          $pick_line_after = $pick_line_before - $batch_discount;
          $pick_vat = $vat_rate>0 ? ($pick_line_after*($vat_rate/100.0)) : 0.0;

          $deduct = $pdo->prepare("UPDATE inventory_batches SET qty_on_hand=qty_on_hand-? WHERE id=? AND qty_on_hand>=?");
          $deduct->execute([$qpick,$bid,$qpick]);
          if ($deduct->rowCount() !== 1) throw new Exception("Stock changed during checkout. Please review the cart and try again.");

          // Insert sale item per batch
          $pdo->prepare("INSERT INTO sale_items(sale_id,product_id,batch_id,qty,sale_unit,unit_multiplier,pricing_tier,unit_price,cost_price,discount,line_total,vat_amount)
                         VALUES (?,?,?,?,?,?,?,?,?,?,?,?)")
              ->execute([$sale_id,$pid,$bid,$qpick,$sale_unit,$multiplier,$pricing_tier,$unit,(float)$p['cost_price'],$batch_discount,$pick_line_after,$pick_vat]);

          // Stock movement
          $pdo->prepare("INSERT INTO stock_movements(product_id,batch_id,movement_type,qty_change,ref_table,ref_id,notes,performed_by)
                         VALUES (?,?, 'SALE', ?, 'sales', ?, ?, ?)")
              ->execute([$pid,$bid,-$qpick,$sale_id,$invoice,$cashier]);
        }

        $subtotal += $line_after;
        $vat_total += $vat;
        $discount_total += $item_discount;
      }

      $sale_discount = (float)($_POST['sale_discount'] ?? 0);
      if ($sale_discount < 0) $sale_discount = 0;
      $max_sale_discount = $subtotal + $vat_total;
      if ($sale_discount > $max_sale_discount) $sale_discount = $max_sale_discount;
      $discount_total += $sale_discount;

      $grand=$subtotal + $vat_total - $sale_discount;
      if ($is_credit_txn) {
        $paid = min($grand, max(0.0, (float)($_POST['amount_paid'] ?? 0)));
        $cash_amount = $payment_method === 'CASH' ? $paid : 0.0;
        $cashless_amount = $payment_method === 'CASH' ? 0.0 : $paid;
        $change = 0.0;
      } else {
        $paid = $payment_method === 'MIXED'
          ? ($cash_amount + $cashless_amount)
          : (float)($_POST['amount_paid'] ?? $grand);
        if ($paid < $grand) {
          throw new Exception("Insufficient payment. Amount due is " . number_format($grand, 2));
        }
        if ($payment_method !== 'CASH') {
          $cash_amount = 0.0;
          $cashless_amount = $paid;
        } elseif ($payment_method === 'CASH') {
          $cash_amount = $paid;
          $cashless_amount = 0.0;
        }
        $change = $paid - $grand;
        if($change < 0) $change = 0;
      }

      try {
        $pdo->prepare("UPDATE sales SET subtotal=?, discount_total=?, vat_total=?, grand_total=?, amount_paid=?, change_amount=?, payment_provider=?, payment_ref=?, cash_amount=?, cashless_amount=? WHERE id=?")
            ->execute([
              $subtotal,
              $discount_total,
              $vat_total,
              $grand,
              $paid,
              $change,
              $payment_provider,
              $payment_ref !== '' ? $payment_ref : null,
              $cash_amount,
              $cashless_amount,
              $sale_id
            ]);
      } catch (PDOException $e) {
        if ((int)($e->errorInfo[1] ?? 0) === 1054) {
          $pdo->prepare("UPDATE sales SET subtotal=?, discount_total=?, vat_total=?, grand_total=?, amount_paid=?, change_amount=? WHERE id=?")
              ->execute([$subtotal,$discount_total,$vat_total,$grand,$paid,$change,$sale_id]);
        } else {
          throw $e;
        }
      }

      $balance_due = $is_credit_txn ? max(0.0, $grand - $paid) : 0.0;
      $due_date = $is_credit_txn && !empty($_POST['due_date']) ? $_POST['due_date'] : null;
      $transaction_type = $is_credit_txn ? 'CREDIT' : ($sale_has_wholesale ? 'WHOLESALE' : 'RETAIL');
      $pdo->prepare("UPDATE sales SET transaction_type=?,due_date=?,balance_due=? WHERE id=?")->execute([$transaction_type,$due_date,$balance_due,$sale_id]);
      if ($customer_id) {
        if ($balance_due > 0) $pdo->prepare("UPDATE customers SET outstanding_balance=outstanding_balance+? WHERE id=?")->execute([$balance_due,$customer_id]);
        if ($paid > 0) {
          $pdo->prepare("UPDATE customers SET loyalty_points=loyalty_points+? WHERE id=?")->execute([floor($paid/100),$customer_id]);
          $pdo->prepare("INSERT INTO customer_payments(customer_id,sale_id,amount,payment_method,reference_no,received_by) VALUES (?,?,?,?,?,?)")->execute([$customer_id,$sale_id,$paid,$payment_method,$payment_ref?:null,$cashier]);
        }
      }
      $sale_action = $is_credit_txn ? "SALE_CREDIT" : "SALE_PAID";
      audit($pdo, $cashier, $sale_action, "sales", $sale_id, "invoice=$invoice total=$grand");

      // clear approval flag + cart
      unset($_SESSION['pharma_approved']);
      $_SESSION['cart']=[];
      $_SESSION['shortage_overrides']=[];

      $pdo->commit();
      $ok=$is_credit_txn ? "Credit sale saved. Invoice: $invoice" : "Sale completed. Invoice: $invoice";
      $checkout_invoice_for_receipt = $invoice;
      $checkout_should_open_drawer = (!$is_credit_txn && in_array($payment_method, ['CASH','MIXED'], true));
    }
  }catch(Exception $e){
    if($pdo->inTransaction()) $pdo->rollBack();
    $msg = $e->getMessage();

    // Convert insufficient stock exception into a tracked restock request + popup.
    if ($action === 'checkout' && preg_match('/Insufficient stock for product_id=(\d+)(?:\s+required=([0-9.]+)\s+available=([0-9.]+))?/i', $msg, $m)) {
      $pid = (int)$m[1];
      $required_qty = isset($m[2]) ? (float)$m[2] : (float)($_SESSION['cart'][$pid]['qty'] ?? 0);
      $available_qty = isset($m[3]) ? (float)$m[3] : 0.0;
      $shortage_qty = max(0.0, $required_qty - $available_qty);
      $product_name = "Product #$pid";
      try {
        $pstmt = $pdo->prepare("SELECT product_name FROM products WHERE id=? LIMIT 1");
        $pstmt->execute([$pid]);
        $prow = $pstmt->fetch();
        if (!empty($prow['product_name'])) {
          $product_name = (string)$prow['product_name'];
        }

        $uid = (int)($_SESSION['uid'] ?? 0);
        $note = "Auto-created from checkout shortage";
        $rstmt = $pdo->prepare("
          INSERT INTO restock_requests(product_id, requested_qty, available_qty, shortage_qty, status, requested_by, note)
          VALUES (?,?,?,?, 'PENDING', ?, ?)
        ");
        $rstmt->execute([$pid, $required_qty, $available_qty, $shortage_qty, $uid, $note]);
        $request_id = (int)$pdo->lastInsertId();

        $_SESSION['restock_popup'] = [
          'request_id' => $request_id,
          'product_id' => $pid,
          'product_name' => $product_name,
          'requested_qty' => $required_qty,
          'available_qty' => $available_qty,
          'shortage_qty' => $shortage_qty,
        ];

        audit($pdo, $uid, "RESTOCK_REQUEST_CREATE", "restock_requests", $request_id, "pid=$pid shortage=$shortage_qty");
      } catch (Throwable $inner) {
        // Keep original error if request creation fails.
      }

      $err = "Insufficient stock for {$product_name}. Approval is required to proceed with restock request.";
    } else {
      $err = $msg;
    }
  }
}

$cart=normalize_cart($_SESSION['cart']);
$items=[];
$total=0;
$vat_preview=0;
$vatable_base_preview=0;
$non_vatable_preview=0;
if($cart){
  $ids=array_keys($cart);
  $in=implode(',',array_fill(0,count($ids),'?'));
  $preview_wholesale_select = $has_wholesale_price ? ", p.wholesale_price" : ", NULL AS wholesale_price";
  $preview_wholesale_group = $has_wholesale_price ? ", p.wholesale_price" : "";
  $stmt=$pdo->prepare("
    SELECT
      p.id,
      p.sku,
      p.product_name,
      p.cost_price,
      p.image_url,
      p.sell_price,
      p.discounted_retail_price,
      p.case_price,
      p.pack_price,
      p.pieces_per_pack,
      p.pieces_per_case,
      p.min_wholesale_qty
      {$preview_wholesale_select},
      p.vat_rate,
      p.is_rx,
      p.is_regulated,
      COALESCE(SUM(b.qty_on_hand), 0) AS available_stock
    FROM products p
    LEFT JOIN inventory_batches b ON b.product_id = p.id
    WHERE p.id IN ($in)
    GROUP BY p.id, p.sku, p.product_name, p.image_url, p.sell_price, p.piece_price, p.cost_price, p.discounted_retail_price, p.case_price, p.pack_price, p.pieces_per_pack, p.pieces_per_case, p.min_wholesale_qty {$preview_wholesale_group}, p.vat_rate, p.is_rx, p.is_regulated
  ");
  $stmt->execute($ids);
  $items=$stmt->fetchAll();
  foreach($items as $p){
    $pid=(int)$p['id'];
    $qty=(float)$cart[$pid]['qty'];
    $sale_unit=(string)($cart[$pid]['sale_unit']??'PIECE'); $multiplier=max(1.0,(float)($cart[$pid]['unit_multiplier']??1));
    $auto_price=commerce_auto_price($p,$qty,$sale_unit,$use_wholesale?'WHOLESALE':'AUTO');
    $unit_price=$cart[$pid]['unit_price']!==null?(float)$cart[$pid]['unit_price']:(float)$auto_price['price']; $cart[$pid]['pricing_tier']=$cart[$pid]['unit_price']!==null?'MANUAL':$auto_price['tier'];
    $line_before = $qty*$unit_price;
    $discount = (float)($cart[$pid]['discount'] ?? 0);
    if ($discount < 0) $discount = 0;
    if ($discount > $line_before) $discount = $line_before;
    $line_after = $line_before - $discount;
    $total += $line_after;
    $vat_rate = (float)($p['vat_rate'] ?? 0);
    if ($vat_rate > 0) {
      $vatable_base_preview += $line_after;
      $vat_preview += ($line_after * ($vat_rate / 100.0));
    } else {
      $non_vatable_preview += $line_after;
    }
  }
}
$checkout_due_base = $total + $vat_preview;
$amount_paid_default = $is_credit_txn ? 0 : $checkout_due_base;

include "_header.php";
?>
<div class="pos-sale">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">New Sale</h4>
    <div>
      <a class="btn btn-outline-secondary btn-sm" href="approvals.php">Approvals</a>
    </div>
  </div>

  <?php if($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
  <?php if($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

  <div class="row g-3">
    <div class="col-lg-5">
      <div class="card shadow-sm">
        <div class="card-header">Scan / Add Item</div>
        <div class="card-body">
          <form method="post" class="row g-2" id="addToCartForm">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
            <input type="hidden" name="action" value="add">
            <div class="col-6 position-relative">
              <label class="form-label" for="codeInput">Barcode or SKU</label>
              <input class="form-control" id="codeInput" name="code" placeholder="Barcode or SKU" autocomplete="off" autofocus>
              <div id="codeSuggest" class="list-group position-absolute w-100 shadow-sm" style="z-index: 1050; display: none;"></div>
            </div>
            <div class="col-3">
              <label class="form-label" for="qtyInput">Qty</label>
              <input class="form-control" id="qtyInput" name="qty" type="number" min="0.01" step="0.01" value="1">
            </div>
            <div class="col-3">
              <label class="form-label" for="saleUnitInput">Unit</label>
              <select class="form-select" id="saleUnitInput" name="sale_unit"><option value="PIECE">Piece</option><option value="PACK">Pack</option><option value="BOX">Box</option><option value="CASE">Case</option></select>
            </div>
            <div class="col-12">
              <label class="form-label" for="itemSearchInput">Item search</label>
              <input class="form-control" id="itemSearchInput" placeholder="Search by name, SKU, or barcode" autocomplete="off">
            </div>
            <div class="col-12"><button class="btn btn-primary w-100" type="submit" id="addToCartBtn">Add to Cart</button></div>
          </form>
          <hr>
          <form method="post">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
            <input type="hidden" name="action" value="clear">
            <button class="btn btn-outline-danger w-100">Clear Cart</button>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-7">
      <div class="card shadow-sm">
        <div class="card-header">Cart</div>
        <div class="table-responsive">
          <table class="table table-sm mb-0 cart-table">
            <thead><tr><th>Item</th><th>Qty / Unit</th><th>Unit Price</th><th>Discount</th><th>Line Total</th><th>Stock (pcs)</th><th>Flags</th></tr></thead>
            <tbody>
            <?php if(!$items): ?>
              <tr><td colspan="7" class="text-muted p-3">Cart empty.</td></tr>
            <?php endif; ?>
            <?php foreach($items as $p): $pid=(int)$p['id']; $qty=(float)$cart[$pid]['qty']; $sale_unit=(string)($cart[$pid]['sale_unit']??'PIECE'); $multiplier=max(1.0,(float)($cart[$pid]['unit_multiplier']??1)); $display_qty=$qty/$multiplier; $auto_price=commerce_auto_price($p,$qty,$sale_unit,$use_wholesale?'WHOLESALE':'AUTO'); $unit_price=$cart[$pid]['unit_price']!==null?(float)$cart[$pid]['unit_price']:(float)$auto_price['price']; $display_unit_price=$unit_price*$multiplier; $pricing_tier=$cart[$pid]['unit_price']!==null?'MANUAL':$auto_price['tier']; $below_cost=$unit_price<(float)$p['cost_price']; $line_before=$qty*$unit_price; $discount=(float)($cart[$pid]['discount']??0);if($discount<0)$discount=0;if($discount>$line_before)$discount=$line_before;$line=$line_before-$discount; ?>
              <tr class="js-cart-row" data-form-id="line-form-<?= $pid ?>">
                <td><div class="d-flex gap-2 align-items-center"><?php if(!empty($p['image_url'])): ?><img src="<?= htmlspecialchars($p['image_url']) ?>" alt="" class="cart-product-image rounded bg-white"><?php endif; ?><div><div class="fw-semibold"><?= htmlspecialchars($p['product_name']) ?></div><div class="small text-muted"><?= htmlspecialchars(ucfirst(strtolower($sale_unit))) ?> ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â· <?= htmlspecialchars($pricing_tier) ?></div></div></div></td>
                <td>
                  <form method="post" class="cart-qty-form" id="line-form-<?= $pid ?>">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
                    <input type="hidden" name="action" value="setline">
                    <input type="hidden" name="pid" value="<?= $pid ?>">
                    <input class="form-control form-control-sm" name="qty" type="number" min="0.01" step="0.01" value="<?= number_format($display_qty,2,'.','') ?>" aria-label="Quantity"><select class="form-select form-select-sm" name="sale_unit" aria-label="Sale unit"><?php foreach(['PIECE'=>'Piece','PACK'=>'Pack','BOX'=>'Box','CASE'=>'Case'] as $uv=>$ul): ?><option value="<?= $uv ?>" <?= $sale_unit===$uv?'selected':'' ?>><?= $ul ?></option><?php endforeach; ?></select>
                  </form>
                </td>
                <td><?php if ($can_adjust_price): ?><div class="small text-muted mb-1">Price per piece</div><div class="input-group input-group-sm"><input class="form-control js-line-price" name="unit_price" form="line-form-<?= $pid ?>" type="number" min="0" step="0.01" value="<?= number_format($unit_price,2,'.','') ?>" aria-label="Manual price per piece"><button class="btn btn-outline-secondary js-round-price" type="button" title="Round up to next peso">Round</button></div><div class="small text-muted mt-1">Selected <?= htmlspecialchars(strtolower($sale_unit)) ?>: <?= number_format($display_unit_price,2) ?></div><?php else: ?><div class="cart-unit-price"><?= number_format($display_unit_price,2) ?></div><div class="small text-muted">per <?= htmlspecialchars(strtolower($sale_unit)) ?></div><?php endif; ?><?php if ($below_cost && $can_adjust_price): ?><div class="text-warning small mt-1"><i class="bi bi-exclamation-triangle"></i> Below cost</div><?php endif; ?></td>
                <td>
                  <input class="form-control form-control-sm" name="discount" form="line-form-<?= $pid ?>" type="number" step="0.01" value="<?= number_format($discount,2,'.','') ?>" placeholder="Disc">
                </td>
                <td><?= number_format($line,2) ?></td>
                <td><?= number_format((float)($p['available_stock'] ?? 0),2) ?></td>
                <td>
                  <?php if($p['is_rx']): ?><span class="badge bg-danger">RX</span><?php endif; ?>
                  <?php if($p['is_regulated']): ?><span class="badge bg-warning text-dark">REG</span><?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div class="card-body border-top">
          <div class="d-flex justify-content-between"><div>Subtotal (ex VAT)</div><div class="fw-bold"><?= number_format($total,2) ?></div></div>
          <div class="text-muted small">Tax breakdown preview updates with sale discount.</div>
          <div class="mt-2 small border rounded p-2">
            <div class="d-flex justify-content-between"><span>VATable Sales</span><span id="tax_vatable_sales"><?= number_format($vatable_base_preview,2) ?></span></div>
            <div class="d-flex justify-content-between"><span>VAT Amount</span><span id="tax_vat_amount"><?= number_format($vat_preview,2) ?></span></div>
            <div class="d-flex justify-content-between"><span>Non-VATable</span><span id="tax_non_vatable"><?= number_format($non_vatable_preview,2) ?></span></div>
          </div>
          <hr>
          <form method="post" class="row g-2" id="checkoutForm">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
            <input type="hidden" name="action" value="checkout">
            <div class="col-md-4" id="payment_method_wrap">
              <label class="form-label">Payment</label>
              <select class="form-select" name="payment_method" id="payment_method">
                <option value="CASH" <?= $selected_payment_method === 'CASH' ? 'selected' : '' ?>>Cash</option>
                <option value="GCASH" <?= $selected_payment_method === 'GCASH' ? 'selected' : '' ?>>GCash</option>
                <option value="MAYA" <?= $selected_payment_method === 'MAYA' ? 'selected' : '' ?>>Maya</option>
                <option value="CARD" <?= $selected_payment_method === 'CARD' ? 'selected' : '' ?>>Card</option><option value="BANK_TRANSFER" <?= $selected_payment_method === 'BANK_TRANSFER' ? 'selected' : '' ?>>Bank transfer</option>
                <option value="MIXED" <?= $selected_payment_method === 'MIXED' ? 'selected' : '' ?>>Mixed</option>
              </select>
            </div>
            <div class="col-md-4" id="cashless_method_wrap" style="display:none;">
              <label class="form-label">Cashless method</label>
              <select class="form-select" name="cashless_method" id="cashless_method">
                <option value="">Select</option>
                <option value="GCASH">GCash</option>
                <option value="MAYA">Maya</option>
                <option value="CARD">Card</option><option value="BANK_TRANSFER">Bank transfer</option>
              </select>
            </div>
            <div class="col-md-4" id="payment_ref_wrap" style="display:none;">
              <label class="form-label">Payment reference</label>
              <input class="form-control" name="payment_ref" id="payment_ref" placeholder="Ref no. / Txn ID">
            </div>
            <div class="col-md-4">
              <label class="form-label">Sale Discount</label>
              <input class="form-control" name="sale_discount" id="sale_discount" type="number" min="0" step="0.01" value="0">
            </div>
            <div class="col-md-4 d-flex align-items-end">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="use_wholesale" id="use_wholesale" value="1" <?= $use_wholesale ? 'checked' : '' ?>>
                <label class="form-check-label" for="use_wholesale">Wholesale Pricing</label>
                <?php if (!$has_wholesale_price): ?>
                  <div class="small text-muted">No wholesale column found. Retail price will be used.</div>
                <?php endif; ?>
              </div>
            </div>
            <div class="col-md-4 d-flex align-items-end">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_credit_txn" id="is_credit_txn" value="1" <?= $is_credit_txn ? 'checked' : '' ?>>
                <label class="form-check-label" for="is_credit_txn">Transaction is Credit</label>
              </div>
            </div>
            <div class="col-md-4" id="due_date_wrap" style="display:none;"><label class="form-label">Due date</label><input class="form-control" name="due_date" id="due_date" type="date"></div>            <div class="col-md-4" id="customer_name_wrap">
              <label class="form-label" for="customer_name">Customer name</label>
              <input class="form-control" name="customer_name" id="customer_name" list="customerNameList" value="<?= htmlspecialchars($customer_name_input) ?>" placeholder="Required for credit">
              <datalist id="customerNameList">
                <?php foreach ($customer_suggestions as $c): ?>
                  <option value="<?= htmlspecialchars((string)$c['full_name']) ?>"></option>
                <?php endforeach; ?>
              </datalist>
            </div>
            <div class="col-md-4" id="cash_amount_wrap" style="display:none;">
              <label class="form-label">Cash amount</label>
              <input class="form-control" name="cash_amount" id="cash_amount" type="number" min="0" step="0.01" value="0">
            </div>
            <div class="col-md-4" id="cashless_amount_wrap" style="display:none;">
              <label class="form-label">Cashless amount</label>
              <input class="form-control" name="cashless_amount" id="cashless_amount" type="number" min="0" step="0.01" value="0">
            </div>
            <div class="col-md-4">
              <label class="form-label">Amount Due</label>
              <input class="form-control" id="amount_due" type="number" step="0.01" value="<?= number_format($checkout_due_base,2,'.','') ?>" readonly data-base-due="<?= number_format($checkout_due_base,2,'.','') ?>" data-base-vatable="<?= number_format($vatable_base_preview,2,'.','') ?>" data-base-non-vatable="<?= number_format($non_vatable_preview,2,'.','') ?>" data-base-vat="<?= number_format($vat_preview,2,'.','') ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">Amount Paid</label>
              <input class="form-control" name="amount_paid" id="amount_paid" type="number" min="0" step="0.01" value="<?= number_format($amount_paid_default,2,'.','') ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">Change</label>
              <input class="form-control" id="change_amount_display" type="number" step="0.01" value="0.00" readonly>
            </div>
            <div class="col-md-4 d-flex align-items-end">
              <button class="btn btn-success w-100">Checkout</button>
            </div>
            <div class="col-12 text-muted small">
              If cart contains RX/REG items: pharmacist must approve first (Approvals page).
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="card shadow-sm mt-3">
    <div class="card-header">Item Search Results</div>
    <div class="table-responsive">
      <table class="table table-sm mb-0" id="itemSearchTable" style="display: none;">
        <thead>
          <tr>
            <th>Item No</th>
            <th>Product No</th>
            <th>Product Name</th>
            <th>Batch No</th>
            <th>Retail Price</th>
            <th>Stocks</th>
            <th>Exp Date</th>
          </tr>
        </thead>
        <tbody id="itemSearchTableBody"></tbody>
      </table>
    </div>
  </div>

  <div id="voidConfirmModal" class="void-confirm-modal" style="display:none;" aria-hidden="true">
    <div class="void-confirm-dialog" role="dialog" aria-modal="true" aria-labelledby="voidConfirmTitle">
      <div class="void-confirm-header">
        <div class="void-confirm-title" id="voidConfirmTitle">Confirmation</div>
        <button type="button" class="void-confirm-close" id="voidCloseBtn" aria-label="Close">&times;</button>
      </div>
      <div class="void-confirm-body">
        <div class="void-confirm-icon">?</div>
        <div class="void-confirm-text">Void this item?</div>
      </div>
      <div class="void-confirm-actions">
        <button type="button" class="btn btn-sm btn-light void-btn-ok" id="voidConfirmBtn">OK</button>
        <button type="button" class="btn btn-sm btn-light void-btn-cancel" id="voidCancelBtn">Cancel</button>
      </div>
    </div>
  </div>
</div>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Manrope:wght@400;500;600&display=swap');

  .pos-sale {
    --ink: #e6edf3;
    --muted: #9aa7b6;
    --accent: #3aa6b9;
    --accent-2: #f2c57c;
    --accent-3: #0a6b72;
    --surface: #121820;
    --surface-2: #0d1218;
    --border: #1f2a36;
    background: radial-gradient(1200px 420px at 8% -10%, #1c2a36 0%, transparent 60%),
      radial-gradient(1000px 520px at 100% 0%, #1b1f2a 0%, transparent 55%),
      linear-gradient(180deg, #0f141b 0%, #0b0f15 100%);
    border-radius: 18px;
    padding: 18px;
    box-shadow: 0 18px 40px rgba(23, 33, 43, 0.08);
    font-family: "Manrope", "Trebuchet MS", sans-serif;
    color: var(--ink);
  }

  .pos-sale h4 {
    font-family: "Fraunces", "Georgia", serif;
    letter-spacing: 0.2px;
  }

  .pos-sale label,
  .pos-sale .form-label,
  .pos-sale .text-muted,
  .pos-sale .small,
  .pos-sale .card-body,
  .pos-sale .table tbody td,
  .pos-sale .table tbody th {
    color: var(--ink);
  }

  .pos-sale .text-muted,
  .pos-sale .small {
    color: var(--muted) !important;
  }

  .pos-sale ::placeholder {
    color: #6f7f8f;
  }

  .pos-sale .form-control::placeholder {
    color: #6f7f8f;
  }

  .pos-sale .card {
    border: 1px solid var(--border);
    border-radius: 16px;
    background: var(--surface);
    box-shadow: 0 12px 26px rgba(0, 0, 0, 0.4);
    animation: rise-in 0.45s ease both;
  }

  .pos-sale .card-header {
    background: linear-gradient(120deg, #161f29 0%, #0f1720 100%);
    color: var(--ink);
    font-weight: 600;
    letter-spacing: 0.2px;
    border-bottom: 1px solid var(--border);
  }

  .pos-sale .table thead th {
    background: #0f1a22;
    color: #d5e2ea;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.72rem;
    letter-spacing: 0.08em;
    border-bottom: 1px solid var(--border);
  }

  .pos-sale .table {
    --bs-table-bg: transparent;
    --bs-table-color: var(--ink);
    --bs-table-border-color: var(--border);
  }

  .pos-sale .cart-table {
    min-width: 980px;
    table-layout: fixed;
  }

  .pos-sale .cart-table th:nth-child(1) { width: 220px; }
  .pos-sale .cart-table th:nth-child(2) { width: 175px; }
  .pos-sale .cart-table th:nth-child(3) { width: 160px; }
  .pos-sale .cart-table th:nth-child(4) { width: 125px; }
  .pos-sale .cart-table th:nth-child(5),
  .pos-sale .cart-table th:nth-child(6) { width: 120px; }
  .pos-sale .cart-table th:nth-child(7) { width: 60px; }

  .pos-sale .cart-table td {
    vertical-align: middle;
  }

  .pos-sale .cart-product-image {
    width: 42px;
    height: 42px;
    flex: 0 0 42px;
    object-fit: contain;
  }

  .pos-sale .cart-qty-form {
    display: grid;
    grid-template-columns: 72px minmax(88px, 1fr);
    gap: 6px;
    align-items: center;
  }

  .pos-sale .cart-unit-price {
    color: var(--accent-2);
    font-size: 1rem;
    font-weight: 700;
    white-space: nowrap;
  }

  .pos-sale .table > :not(caption) > * > * {
    background-color: #101821;
    color: var(--ink);
  }

  .pos-sale .table tbody tr:hover {
    background: #141d26;
  }

  .pos-sale .form-control,
  .pos-sale .form-select {
    border-radius: 12px;
    border: 1px solid var(--border);
    background: #0f1620;
    color: var(--ink);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.05);
  }

  .pos-sale .form-control:focus,
  .pos-sale .form-select:focus {
    border-color: #3aa6b9;
    box-shadow: 0 0 0 0.2rem rgba(58, 166, 185, 0.2);
  }

  .pos-sale .btn-primary {
    background: linear-gradient(135deg, #2a8ea0 0%, #0f5966 100%);
    border: none;
    box-shadow: 0 8px 18px rgba(0, 0, 0, 0.35);
  }

  .pos-sale .btn-primary:hover {
    filter: brightness(1.05);
  }

  .pos-sale .btn-success {
    background: linear-gradient(135deg, #1f8f5a 0%, #145236 100%);
    border: none;
    box-shadow: 0 8px 18px rgba(0, 0, 0, 0.35);
  }

  .pos-sale .btn-outline-danger {
    border-color: #d25c5c;
    color: #d25c5c;
  }

  .pos-sale .btn-outline-primary {
    border-color: #3aa6b9;
    color: #3aa6b9;
  }

  .pos-sale .btn-outline-secondary {
    border-color: #4f5d6b;
    color: #b8c3cf;
  }

  .pos-sale .badge.bg-danger {
    background: #e24646 !important;
  }

  .pos-sale .badge.bg-warning {
    background: #f2c57c !important;
  }

  .pos-sale .badge.bg-info {
    background: #4fb9ad !important;
  }

  .pos-sale .alert {
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.08);
  }

  .void-confirm-modal {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.55);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1100;
    padding: 16px;
  }

  .void-confirm-dialog {
    width: min(300px, 94vw);
    border: 1px solid #a6a6a6;
    border-radius: 8px;
    background: #f3f3f3;
    color: #111;
    box-shadow: 0 14px 32px rgba(0, 0, 0, 0.45);
    overflow: hidden;
  }

  .void-confirm-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 10px;
    border-bottom: 1px solid #d2d2d2;
    background: #f1f1f1;
  }

  .void-confirm-title {
    font-size: 14px;
    color: #6b6b6b;
  }

  .void-confirm-close {
    border: 0;
    background: transparent;
    color: #777;
    font-size: 20px;
    line-height: 1;
    cursor: pointer;
    padding: 0 2px;
  }

  .void-confirm-close:hover {
    color: #333;
  }

  .void-confirm-body {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 16px 14px 14px;
    background: #f3f3f3;
  }

  .void-confirm-icon {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    color: #fff;
    background: #2f64c7;
    box-shadow: inset 0 0 0 2px #ffffff, 0 0 0 1px #8ba4d7;
  }

  .void-confirm-text {
    color: #111;
    font-size: 18px;
  }

  .void-confirm-actions {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    padding: 10px 14px;
    border-top: 1px solid #d2d2d2;
    background: #f3f3f3;
  }

  .void-btn-ok,
  .void-btn-cancel {
    min-width: 74px;
    border: 1px solid #a8a8a8 !important;
    color: #000 !important;
    background: linear-gradient(#fbfbfb, #e6e6e6) !important;
  }

  .void-btn-ok:hover,
  .void-btn-cancel:hover {
    background: linear-gradient(#ffffff, #efefef) !important;
  }

  #codeSuggest {
    max-height: 240px;
    overflow-y: auto;
  }

  #codeSuggest .list-group-item {
    border: 0;
    border-bottom: 1px solid #1a2530;
    background: #0f1620;
    color: var(--ink);
  }

  #codeSuggest .list-group-item:hover {
    background: #15202b;
  }

  @keyframes rise-in {
    from { transform: translateY(12px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
  }

  @media (max-width: 992px) {
    .pos-sale {
      padding: 12px;
      border-radius: 12px;
    }
  }
</style>
<script>
  (function () {
    var input = document.getElementById("codeInput");
    var list = document.getElementById("codeSuggest");
    var searchInput = document.getElementById("itemSearchInput");
    var searchTable = document.getElementById("itemSearchTable");
    var searchBody = document.getElementById("itemSearchTableBody");
    if (!input || !list) return;

    var controller = null;
    var timer = null;

    function renderOptions(targetList, items, onPick) {
      if (!targetList) return;
      targetList.innerHTML = "";
      if (!items.length) {
        targetList.style.display = "none";
        return;
      }
      items.forEach(function (item) {
        var btn = document.createElement("button");
        btn.type = "button";
        btn.className = "list-group-item list-group-item-action";
        btn.textContent = item.label;
        btn.dataset.code = item.code;
        btn.addEventListener("mousedown", function (e) {
          e.preventDefault();
          onPick(item);
        });
        targetList.appendChild(btn);
      });
      targetList.style.display = "block";
    }

    function renderTable(items) {
      if (!searchTable || !searchBody) return;
      searchBody.innerHTML = "";
      if (!items.length) {
        searchTable.style.display = "none";
        return;
      }
      items.forEach(function (item) {
        var tr = document.createElement("tr");
        tr.style.cursor = "pointer";
        tr.addEventListener("click", function () {
          input.value = item.code || "";
          input.focus();
        });

        var cells = [
          item.item_no,
          item.product_no,
          item.product_name,
          item.batch_no,
          item.retail_price,
          item.stock,
          item.exp_date
        ];
        cells.forEach(function (value) {
          var td = document.createElement("td");
          td.textContent = value;
          tr.appendChild(td);
        });
        searchBody.appendChild(tr);
      });
      searchTable.style.display = "";
    }

    function fetchSuggest(query, onDone) {
      if (controller) controller.abort();
      controller = new AbortController();
      fetch("api/product_suggest.php?q=" + encodeURIComponent(query), { signal: controller.signal })
        .then(function (res) { return res.json(); })
        .then(function (data) { onDone(data || []); })
        .catch(function () { /* ignore */ });
    }

    function handleInputChange(value, onDone) {
      var q = value.trim();
      clearTimeout(timer);
      if (q.length < 2) { onDone([]); return; }
      timer = setTimeout(function () {
        fetchSuggest(q, onDone);
      }, 180);
    }

    input.addEventListener("input", function () {
      handleInputChange(input.value, function (items) {
        renderOptions(list, items, function (item) {
          input.value = item.code;
          list.style.display = "none";
          input.focus();
        });
        renderTable(items);
      });
      if (!input.value.trim()) {
        renderTable([]);
      }
    });

    if (searchInput && searchTable && searchBody) {
      searchInput.addEventListener("input", function () {
        handleInputChange(searchInput.value, function (items) {
          renderTable(items);
        });
        if (!searchInput.value.trim()) {
          renderTable([]);
        }
      });
    }

    var addToCartForm = document.getElementById("addToCartForm");
    var addToCartBtn = document.getElementById("addToCartBtn");
    if (addToCartForm && addToCartBtn) {
      addToCartForm.addEventListener("submit", function (e) {
        if (addToCartForm.dataset.submitting === "1") {
          e.preventDefault();
          return;
        }
        addToCartForm.dataset.submitting = "1";
        addToCartBtn.disabled = true;
        addToCartBtn.textContent = "Adding...";
      });
    }

    var voidModal = document.getElementById("voidConfirmModal");
    var voidConfirmBtn = document.getElementById("voidConfirmBtn");
    var voidCancelBtn = document.getElementById("voidCancelBtn");
    var voidCloseBtn = document.getElementById("voidCloseBtn");
    var pendingVoidFormId = "";
    function openVoidModal(formId) {
      if (!voidModal) return;
      pendingVoidFormId = formId || "";
      voidModal.style.display = "flex";
      voidModal.setAttribute("aria-hidden", "false");
      if (voidConfirmBtn) voidConfirmBtn.focus();
    }
    function closeVoidModal() {
      if (!voidModal) return;
      voidModal.style.display = "none";
      voidModal.setAttribute("aria-hidden", "true");
      pendingVoidFormId = "";
    }
    if (voidConfirmBtn) {
      voidConfirmBtn.addEventListener("click", function () {
        if (!pendingVoidFormId) return;
        var form = document.getElementById(pendingVoidFormId);
        closeVoidModal();
        if (!form) return;
        var deleteInput = document.createElement("input");
        deleteInput.type = "hidden";
        deleteInput.name = "delete";
        deleteInput.value = "1";
        form.appendChild(deleteInput);
        form.submit();
      });
    }
    if (voidCancelBtn) {
      voidCancelBtn.addEventListener("click", function () {
        closeVoidModal();
      });
    }
    if (voidCloseBtn) {
      voidCloseBtn.addEventListener("click", function () {
        closeVoidModal();
      });
    }
    if (voidModal) {
      voidModal.addEventListener("click", function (e) {
        if (e.target === voidModal) {
          closeVoidModal();
        }
      });
    }
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape" && voidModal && voidModal.style.display !== "none") {
        closeVoidModal();
      }
    });
    document.querySelectorAll(".js-round-price").forEach(function (button) {
      button.addEventListener("click", function () {
        var row = button.closest(".js-cart-row");
        var input = row ? row.querySelector(".js-line-price") : null;
        var formId = row ? row.getAttribute("data-form-id") : "";
        var form = formId ? document.getElementById(formId) : null;
        if (!input || !form) return;
        input.value = Math.ceil(parseFloat(input.value || "0")).toFixed(2);
        form.submit();
      });
    });
    var cartRows = document.querySelectorAll(".js-cart-row");
    cartRows.forEach(function (row) {
      var formId = row.getAttribute("data-form-id") || "";
      if (!formId) return;
      row.addEventListener("click", function (e) {
        var tag = (e.target && e.target.tagName) ? e.target.tagName.toLowerCase() : "";
        if (tag === "input" || tag === "button" || tag === "select" || tag === "textarea" || tag === "label") {
          return;
        }
        var form = document.getElementById(formId);
        if (form) form.submit();
      });
      row.addEventListener("contextmenu", function (e) {
        e.preventDefault();
        openVoidModal(formId);
      });
    });

    document.addEventListener("click", function (e) {
      if (!list.contains(e.target) && e.target !== input) {
        list.style.display = "none";
      }
      if (searchTable && searchInput) {
        if (!searchTable.contains(e.target) && e.target !== searchInput) {
          searchTable.style.display = "none";
        }
      }
    });
  })();
</script>
<script>
  (function () {
    var method = document.getElementById("payment_method");
    var creditToggle = document.getElementById("is_credit_txn");
    var wholesaleToggle = document.getElementById("use_wholesale");
    var paymentMethodWrap = document.getElementById("payment_method_wrap");
    var refWrap = document.getElementById("payment_ref_wrap");
    var refInput = document.getElementById("payment_ref");
    var cashlessMethodWrap = document.getElementById("cashless_method_wrap");
    var cashlessMethod = document.getElementById("cashless_method");
    var cashAmountWrap = document.getElementById("cash_amount_wrap");
    var cashlessAmountWrap = document.getElementById("cashless_amount_wrap");
    var cashAmount = document.getElementById("cash_amount");
    var cashlessAmount = document.getElementById("cashless_amount");
    var amountPaid = document.getElementById("amount_paid");
    var amountDue = document.getElementById("amount_due");
    var changeAmountDisplay = document.getElementById("change_amount_display");
    var saleDiscount = document.getElementById("sale_discount");
    var customerNameInput = document.getElementById("customer_name");
    var dueDateWrap = document.getElementById("due_date_wrap");
    var dueDateInput = document.getElementById("due_date");
    var taxVatableSales = document.getElementById("tax_vatable_sales");
    var taxVatAmount = document.getElementById("tax_vat_amount");
    var taxNonVatable = document.getElementById("tax_non_vatable");

    function toNumber(val) {
      var num = parseFloat(val);
      return isNaN(num) ? 0 : num;
    }
    var baseDue = toNumber(amountDue && amountDue.dataset ? amountDue.dataset.baseDue : 0);
    var baseVatable = toNumber(amountDue && amountDue.dataset ? amountDue.dataset.baseVatable : 0);
    var baseNonVatable = toNumber(amountDue && amountDue.dataset ? amountDue.dataset.baseNonVatable : 0);
    var baseVat = toNumber(amountDue && amountDue.dataset ? amountDue.dataset.baseVat : 0);

    function syncDueAndChange() {
      var discount = toNumber(saleDiscount && saleDiscount.value);
      if (discount < 0) discount = 0;
      if (discount > baseDue) discount = baseDue;
      if (saleDiscount) saleDiscount.value = discount.toFixed(2);

      var due = baseDue - discount;
      if (due < 0) due = 0;
      var paid = toNumber(amountPaid && amountPaid.value);
      var change = paid - due;
      if (change < 0) change = 0;

      var baseTaxablePool = baseVatable + baseNonVatable;
      var discountOnVatable = 0;
      var discountOnNonVatable = 0;
      if (baseTaxablePool > 0) {
        discountOnVatable = discount * (baseVatable / baseTaxablePool);
        discountOnNonVatable = discount * (baseNonVatable / baseTaxablePool);
      }
      var vatableSales = baseVatable - discountOnVatable;
      var nonVatableSales = baseNonVatable - discountOnNonVatable;
      if (vatableSales < 0) vatableSales = 0;
      if (nonVatableSales < 0) nonVatableSales = 0;

      if (amountDue) amountDue.value = due.toFixed(2);
      if (changeAmountDisplay) changeAmountDisplay.value = change.toFixed(2);
      if (taxVatableSales) taxVatableSales.textContent = vatableSales.toFixed(2);
      if (taxVatAmount) taxVatAmount.textContent = baseVat.toFixed(2);
      if (taxNonVatable) taxNonVatable.textContent = nonVatableSales.toFixed(2);
    }

    function syncMixedTotal() {
      if (!amountPaid) return;
      var total = toNumber(cashAmount && cashAmount.value) + toNumber(cashlessAmount && cashlessAmount.value);
      amountPaid.value = total.toFixed(2);
      syncDueAndChange();
    }

    function setDisplay(el, show) {
      if (!el) return;
      el.style.display = show ? "" : "none";
    }

    function updateFields() {
      if (!method) return;
      var isCredit = !!(creditToggle && creditToggle.checked);
      var value = method.value || "CASH";
      var isCashless = value === "GCASH" || value === "MAYA" || value === "CARD" || value === "BANK_TRANSFER";
      var isMixed = value === "MIXED";

      if (isCredit) {
        if (method) method.disabled = false;
        if (customerNameInput) customerNameInput.required = true;
        setDisplay(paymentMethodWrap, true);
        setDisplay(dueDateWrap, true);
        setDisplay(refWrap, isCashless); setDisplay(cashlessMethodWrap, false); setDisplay(cashAmountWrap, false); setDisplay(cashlessAmountWrap, false);
        if (amountPaid) amountPaid.readOnly = false;
        if (dueDateInput && !dueDateInput.value) { var d=new Date();d.setDate(d.getDate()+30);dueDateInput.value=d.toISOString().slice(0,10); }
      } else {
        if (method) {
          method.disabled = false;
        }
        if (customerNameInput) {
          customerNameInput.required = false;
        }
        setDisplay(paymentMethodWrap, true);
        setDisplay(dueDateWrap, false);
        setDisplay(refWrap, isCashless || isMixed);
        setDisplay(cashlessMethodWrap, isMixed);
        setDisplay(cashAmountWrap, isMixed);
        setDisplay(cashlessAmountWrap, isMixed);

        if (amountPaid) {
          amountPaid.readOnly = isMixed;
          if (isMixed) {
            syncMixedTotal();
          }
        }
        if (!isMixed && cashlessMethod) {
          cashlessMethod.value = "";
        }
        if (!isCashless && !isMixed && refInput) {
          refInput.value = "";
        }
      }
      syncDueAndChange();
    }

    if (method) {
      method.addEventListener("change", updateFields);
      updateFields();
    }
    if (cashAmount) {
      cashAmount.addEventListener("input", syncMixedTotal);
    }
    if (cashlessAmount) {
      cashlessAmount.addEventListener("input", syncMixedTotal);
    }
    if (amountPaid) {
      amountPaid.addEventListener("input", syncDueAndChange);
    }
    if (saleDiscount) {
      saleDiscount.addEventListener("input", syncDueAndChange);
    }
    if (creditToggle) {
      creditToggle.addEventListener("change", updateFields);
    }
    if (wholesaleToggle) {
      wholesaleToggle.addEventListener("change", syncDueAndChange);
    }
    syncDueAndChange();
  })();
</script>
<?php if ($checkout_invoice_for_receipt): ?>
<div class="modal fade" id="printReceiptModal" tabindex="-1" aria-labelledby="printReceiptModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="printReceiptModalLabel">Receipt Preview</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <iframe
          id="receiptPreviewFrame"
          title="Receipt Preview"
          style="width:100%;height:65vh;border:0;background:#fff;"
        ></iframe>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Later</button>
        <button type="button" class="btn btn-success" id="printReceiptNowBtn">Print Thermal</button>
      </div>
    </div>
  </div>
</div>
<script>
  (function () {
    var invoiceNo = <?= json_encode($checkout_invoice_for_receipt) ?>;
    var shouldOpenDrawer = <?= !empty($checkout_should_open_drawer) ? 'true' : 'false' ?>;
    var autoPrintEnabled = <?= !empty($auto_print_receipt) ? 'true' : 'false' ?>;
    var hasAutoPrinted = false;
    var drawerAttempted = false;

    function tryOpenCashDrawerWithQz() {
      if (drawerAttempted) return;
      drawerAttempted = true;

      // ESC/POS pulse: ESC p m t1 t2 (default pin 2)
      var pulseCmd = String.fromCharCode(27, 112, 0, 25, 250);

      function sendPulse() {
        if (!window.qz || !qz.websocket || !qz.printers || !qz.configs || !qz.print) return;
        qz.websocket.connect({ retries: 0, delay: 0 })
          .then(function () { return qz.printers.getDefault(); })
          .then(function (printer) {
            if (!printer) return Promise.reject(new Error("No default printer"));
            var config = qz.configs.create(printer);
            return qz.print(config, [{ type: "raw", format: "command", data: pulseCmd }]);
          })
          .catch(function () { /* ignore: drawer is optional */ })
          .finally(function () {
            try { qz.websocket.disconnect(); } catch (e) { /* noop */ }
          });
      }

      if (window.qz) {
        sendPulse();
        return;
      }

      // Try to load QZ Tray bridge if available locally.
      var script = document.createElement("script");
      script.src = "http://localhost:8181/qz-tray.js";
      script.async = true;
      script.onload = sendPulse;
      script.onerror = function () { /* ignore */ };
      document.head.appendChild(script);
    }

    function autoPrintReceipt(frame, invoice) {
      if (hasAutoPrinted) return;
      hasAutoPrinted = true;
      if (frame && frame.contentWindow) {
        try {
          frame.contentWindow.focus();
          frame.contentWindow.print();
          return;
        } catch (e) {
          // fallback below
        }
      }
      window.open(
        "print_receipt.php?invoice=" + encodeURIComponent(invoice) + "&thermal=1&auto=1",
        "_blank",
        "noopener,noreferrer"
      );
    }

    window.addEventListener("load", function () {
      var modalEl = document.getElementById("printReceiptModal");
      var printBtn = document.getElementById("printReceiptNowBtn");
      var frame = document.getElementById("receiptPreviewFrame");
      if (!modalEl || !window.bootstrap || !bootstrap.Modal) return;

      var modal = new bootstrap.Modal(modalEl);
      if (frame) {
        frame.src = "print_receipt.php?invoice=" + encodeURIComponent(invoiceNo) + "&thermal=1&embed=1";
      }
      modalEl.addEventListener("shown.bs.modal", function () {
        if (autoPrintEnabled) {
          autoPrintReceipt(frame, invoiceNo);
        }
        if (shouldOpenDrawer) {
          setTimeout(tryOpenCashDrawerWithQz, 450);
        }
      }, { once: true });
      modal.show();

      if (printBtn) {
        printBtn.addEventListener("click", function () {
          autoPrintReceipt(frame, invoiceNo);
          if (shouldOpenDrawer) {
            setTimeout(tryOpenCashDrawerWithQz, 200);
          }
        });
      }
    });
  })();
</script>
<?php endif; ?>
<?php if (!empty($_SESSION['restock_popup']) && is_array($_SESSION['restock_popup']) && empty($_SESSION['restock_popup']['approved'])): ?>
<?php $restock_popup = $_SESSION['restock_popup']; ?>
<div class="modal fade" id="restockApprovalModal" tabindex="-1" aria-labelledby="restockApprovalModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-warning-subtle">
        <h5 class="modal-title" id="restockApprovalModalLabel">Insufficient Stock</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div><strong>Product:</strong> <?= htmlspecialchars((string)($restock_popup['product_name'] ?? '-')) ?></div>
        <div><strong>Requested:</strong> <?= number_format((float)($restock_popup['requested_qty'] ?? 0), 2) ?></div>
        <div><strong>Available:</strong> <?= number_format((float)($restock_popup['available_qty'] ?? 0), 2) ?></div>
        <div><strong>Shortage:</strong> <?= number_format((float)($restock_popup['shortage_qty'] ?? 0), 2) ?></div>
        <div class="mt-2 small text-muted">
          Restock request #<?= (int)($restock_popup['request_id'] ?? 0) ?> created. Approval is required before restock processing.
        </div>
      </div>
      <div class="modal-footer">
        <div class="me-auto small text-danger">Checkout is blocked until sufficient stock is received.</div>
        <a class="btn btn-outline-secondary" href="stockin.php">Go to Stock-in</a>
        <a class="btn btn-primary" href="approvals.php">Get Approval</a>
      </div>
    </div>
  </div>
</div>
<script>
  window.addEventListener('load', function () {
    var modalEl = document.getElementById('restockApprovalModal');
    if (!modalEl || !window.bootstrap || !bootstrap.Modal) return;
    var modal = new bootstrap.Modal(modalEl);
    modal.show();
  });
</script>
<?php endif; ?>
<?php include "_footer.php"; ?>
