<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/audit.php');
require_role(['admin','inventory','pharmacist']);
if (($_SESSION['role'] ?? '') !== 'admin') { http_response_code(403); exit('Administrator access is required to view supplier cost information.'); }

$err = null;
$ok = null;
$schema_missing = false;
$pdo->exec("CREATE TABLE IF NOT EXISTS stock_adjustments(
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,product_id INT UNSIGNED NOT NULL,system_qty DECIMAL(12,2) NOT NULL,actual_qty DECIMAL(12,2) NOT NULL,
 difference_qty DECIMAL(12,2) NOT NULL,reason ENUM('ENCODING_ERROR','COUNTING_CORRECTION','MISSING_STOCK','UNRECORDED_DAMAGE','WRONG_PACK_CONVERSION','OPENING_INVENTORY_CORRECTION','OTHER') NOT NULL,
 notes VARCHAR(500) NULL,adjusted_by INT UNSIGNED NULL,adjusted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY(id),KEY idx_adjustment_product(product_id),KEY idx_adjustment_date(adjusted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

try {
  $products = $pdo->query("SELECT p.id,p.product_name,p.sku,COALESCE(SUM(b.qty_on_hand),0) AS system_qty FROM products p LEFT JOIN inventory_batches b ON b.product_id=p.id WHERE p.is_active=1 GROUP BY p.id,p.product_name,p.sku ORDER BY p.product_name")->fetchAll();
  $batches = $pdo->query("
    SELECT b.id, b.product_id, p.product_name, b.batch_no, b.expiry_date, b.qty_on_hand
    FROM inventory_batches b
    JOIN products p ON p.id=b.product_id
    WHERE b.qty_on_hand > 0
    ORDER BY p.product_name ASC, b.expiry_date IS NULL, b.expiry_date ASC, b.id ASC
  ")->fetchAll();
} catch (PDOException $e) {
  if ((int)($e->errorInfo[1] ?? 0) === 1146) {
    $schema_missing = true;
    $products = [];
    $batches = [];
  } else {
    throw $e;
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $action = $_POST['action'] ?? '';
  try {
    if ($schema_missing) {
      throw new Exception("Database schema is missing. Please import database/database.sql first.");
    }
    if ($action === 'adjust') {
      $product_id=(int)($_POST['product_id']??0);
      $actual_qty=round((float)($_POST['actual_qty']??0),2);
      $reason=strtoupper(trim((string)($_POST['reason']??'')));
      $notes=trim((string)($_POST['notes']??''));
      $reasons=['ENCODING_ERROR','COUNTING_CORRECTION','MISSING_STOCK','UNRECORDED_DAMAGE','WRONG_PACK_CONVERSION','OPENING_INVENTORY_CORRECTION','OTHER'];
      if($product_id<=0||$actual_qty<0)throw new Exception('Product and a non-negative actual quantity are required.');
      if(!in_array($reason,$reasons,true))throw new Exception('Select an adjustment reason.');
      if(mb_strlen($notes)>500)throw new Exception('Notes are too long.');

      $pdo->beginTransaction();
      $pstmt=$pdo->prepare("SELECT id,product_name,cost_price FROM products WHERE id=? AND is_active=1 FOR UPDATE");
      $pstmt->execute([$product_id]);$product=$pstmt->fetch();if(!$product)throw new Exception('Product not found.');
      $bstmt=$pdo->prepare("SELECT id,qty_on_hand,unit_cost,expiry_date,purchase_date FROM inventory_batches WHERE product_id=? ORDER BY (expiry_date IS NULL),expiry_date,(purchase_date IS NULL),purchase_date,id FOR UPDATE");
      $bstmt->execute([$product_id]);$product_batches=$bstmt->fetchAll();
      $system_qty=0.0;foreach($product_batches as $batchRow)$system_qty+=(float)$batchRow['qty_on_hand'];
      $difference=$actual_qty-$system_qty;

      $ins=$pdo->prepare("INSERT INTO stock_adjustments(product_id,system_qty,actual_qty,difference_qty,reason,notes,adjusted_by) VALUES(?,?,?,?,?,?,?)");
      $ins->execute([$product_id,$system_qty,$actual_qty,$difference,$reason,$notes?:null,(int)($_SESSION['uid']??0)]);
      $adjustment_id=(int)$pdo->lastInsertId();
      $movement=$pdo->prepare("INSERT INTO stock_movements(product_id,batch_id,movement_type,qty_change,ref_table,ref_id,notes,performed_by) VALUES(?,?,'ADJUSTMENT',?,'stock_adjustments',?,?,?)");
      $movement_note='Physical count: '.str_replace('_',' ',$reason).($notes!==''?' - '.$notes:'');

      if($difference>0){
        $target_batch=(int)($product_batches[0]['id']??0);
        if($target_batch<=0){
          $batch_no='COUNT-'.date('YmdHis').'-'.$product_id;
          $pdo->prepare("INSERT INTO inventory_batches(product_id,batch_no,purchase_date,received_date,received_unit,entered_qty,unit_multiplier,qty_received,qty_on_hand,unit_cost,purchase_cost,remarks,received_by) VALUES(?,?,CURDATE(),CURDATE(),'PIECE',?,1,?,?,?,?,'Opening physical inventory',?)")
            ->execute([$product_id,$batch_no,$difference,$difference,$difference,(float)$product['cost_price'],(float)$product['cost_price'],(int)($_SESSION['uid']??0)]);
          $target_batch=(int)$pdo->lastInsertId();
        }else{$pdo->prepare("UPDATE inventory_batches SET qty_on_hand=qty_on_hand+? WHERE id=?")->execute([$difference,$target_batch]);}
        $movement->execute([$product_id,$target_batch,$difference,$adjustment_id,$movement_note,(int)($_SESSION['uid']??0)]);
      }elseif($difference<0){
        $remaining=abs($difference);
        foreach($product_batches as $batchRow){
          if($remaining<=0)break;$available=(float)$batchRow['qty_on_hand'];if($available<=0)continue;
          $take=min($remaining,$available);
          $pdo->prepare("UPDATE inventory_batches SET qty_on_hand=qty_on_hand-? WHERE id=? AND qty_on_hand>=?")->execute([$take,(int)$batchRow['id'],$take]);
          $movement->execute([$product_id,(int)$batchRow['id'],-$take,$adjustment_id,$movement_note,(int)($_SESSION['uid']??0)]);
          $remaining-=$take;
        }
        if($remaining>0.001)throw new Exception('Available batch stock changed during adjustment.');
      }
      audit($pdo,$_SESSION['uid'],'PHYSICAL_STOCK_ADJUSTMENT','stock_adjustments',$adjustment_id,"product={$product['product_name']} before=$system_qty actual=$actual_qty difference=$difference reason=$reason");
      $pdo->commit();
      $ok='Stock adjusted from '.number_format($system_qty,2).' to '.number_format($actual_qty,2).' (difference '.number_format($difference,2).').';
    }

    if ($action === 'transfer') {
      $product_id = (int)($_POST['product_id'] ?? 0);
      $from_batch_id = (int)($_POST['from_batch_id'] ?? 0);
      $to_batch_id = (int)($_POST['to_batch_id'] ?? 0);
      $qty = (float)($_POST['qty'] ?? 0);
      $notes = trim($_POST['notes'] ?? '');

      if ($product_id <= 0 || $from_batch_id <= 0 || $to_batch_id <= 0 || $qty <= 0) {
        throw new Exception("Product, batches, and qty are required.");
      }
      if ($from_batch_id === $to_batch_id) {
        throw new Exception("From and To batch must be different.");
      }

      $stmt = $pdo->prepare("SELECT id, product_id, qty_on_hand FROM inventory_batches WHERE id=?");
      $stmt->execute([$from_batch_id]);
      $from = $stmt->fetch();
      $stmt->execute([$to_batch_id]);
      $to = $stmt->fetch();

      if (!$from || !$to) {
        throw new Exception("Invalid batch selection.");
      }
      if ((int)$from['product_id'] !== $product_id || (int)$to['product_id'] !== $product_id) {
        throw new Exception("Batches must match the selected product.");
      }
      if ((float)$from['qty_on_hand'] < $qty) {
        throw new Exception("Insufficient stock in the from batch.");
      }

      $pdo->beginTransaction();
      $pdo->prepare("UPDATE inventory_batches SET qty_on_hand = qty_on_hand - ? WHERE id=?")
        ->execute([$qty, $from_batch_id]);
      $pdo->prepare("UPDATE inventory_batches SET qty_on_hand = qty_on_hand + ? WHERE id=?")
        ->execute([$qty, $to_batch_id]);
      $pdo->prepare("INSERT INTO stock_movements(product_id,batch_id,movement_type,qty_change,ref_table,ref_id,notes,performed_by)
                     VALUES (?,?, 'TRANSFER_OUT', ?, 'inventory_batches', ?, ?, ?)")
        ->execute([$product_id, $from_batch_id, -$qty, $from_batch_id, $notes, $_SESSION['uid'] ?? null]);
      $pdo->prepare("INSERT INTO stock_movements(product_id,batch_id,movement_type,qty_change,ref_table,ref_id,notes,performed_by)
                     VALUES (?,?, 'TRANSFER_IN', ?, 'inventory_batches', ?, ?, ?)")
        ->execute([$product_id, $to_batch_id, $qty, $to_batch_id, $notes, $_SESSION['uid'] ?? null]);
      audit($pdo, $_SESSION['uid'], "TRANSFER_STOCK", "inventory_batches", $from_batch_id, "qty=$qty to_batch=$to_batch_id");
      $pdo->commit();
      $ok = "Stock transferred.";
    }
  } catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    $err = $e->getMessage();
  }
}

if(!$schema_missing){
  $products=$pdo->query("SELECT p.id,p.product_name,p.sku,COALESCE(SUM(b.qty_on_hand),0) AS system_qty FROM products p LEFT JOIN inventory_batches b ON b.product_id=p.id WHERE p.is_active=1 GROUP BY p.id,p.product_name,p.sku ORDER BY p.product_name")->fetchAll();
  $batches=$pdo->query("SELECT b.id,b.product_id,p.product_name,b.batch_no,b.expiry_date,b.qty_on_hand FROM inventory_batches b JOIN products p ON p.id=b.product_id WHERE b.qty_on_hand>0 ORDER BY p.product_name,b.expiry_date IS NULL,b.expiry_date,b.id")->fetchAll();
}

$stock = [];
$low = [];
$batches_recent = [];
if (!$schema_missing) {
  try {
    $stock = $pdo->query("
      SELECT p.id, p.product_name, p.sku, p.min_stock, p.reorder_level, v.stock_on_hand
      FROM v_stock_per_product v
      JOIN products p ON p.id=v.product_id
      WHERE p.is_active=1
      ORDER BY p.product_name ASC
    ")->fetchAll();

    $low = $pdo->query("
      SELECT p.product_name, v.stock_on_hand, p.reorder_level
      FROM v_stock_per_product v
      JOIN products p ON p.id=v.product_id
      WHERE p.is_active=1 AND v.stock_on_hand <= p.reorder_level
      ORDER BY v.stock_on_hand ASC, p.product_name ASC
      LIMIT 50
    ")->fetchAll();

    $batches_recent = $pdo->query("
      SELECT b.id, p.product_name, b.batch_no, b.expiry_date, b.qty_on_hand, b.unit_cost
      FROM inventory_batches b
      JOIN products p ON p.id=b.product_id
      ORDER BY b.created_at DESC
      LIMIT 100
    ")->fetchAll();
  } catch (PDOException $e) {
    if ((int)($e->errorInfo[1] ?? 0) === 1146) {
      try {
        $stock = $pdo->query("
          SELECT p.id, p.product_name, p.sku, p.min_stock, p.reorder_level, COALESCE(SUM(b.qty_on_hand),0) AS stock_on_hand
          FROM products p
          LEFT JOIN inventory_batches b ON b.product_id=p.id
          WHERE p.is_active=1
          GROUP BY p.id
          ORDER BY p.product_name ASC
        ")->fetchAll();

        $low = $pdo->query("
          SELECT p.product_name, COALESCE(SUM(b.qty_on_hand),0) AS stock_on_hand, p.reorder_level
          FROM products p
          LEFT JOIN inventory_batches b ON b.product_id=p.id
          WHERE p.is_active=1
          GROUP BY p.id
          HAVING stock_on_hand <= p.reorder_level
          ORDER BY stock_on_hand ASC, p.product_name ASC
          LIMIT 50
        ")->fetchAll();

        $batches_recent = $pdo->query("
          SELECT b.id, p.product_name, b.batch_no, b.expiry_date, b.qty_on_hand, b.unit_cost
          FROM inventory_batches b
          JOIN products p ON p.id=b.product_id
          ORDER BY b.created_at DESC
          LIMIT 100
        ")->fetchAll();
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

$adjustment_history=[];
if(!$schema_missing){
  $adjustment_history=$pdo->query("SELECT sa.*,p.product_name,p.sku,COALESCE(u.full_name,u.username,'Unknown') adjusted_by_name FROM stock_adjustments sa JOIN products p ON p.id=sa.product_id LEFT JOIN users u ON u.id=sa.adjusted_by ORDER BY sa.adjusted_at DESC,sa.id DESC LIMIT 200")->fetchAll();
}

include "_header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Inventory Management</h4>
</div>
<?php if ($schema_missing): ?>
  <div class="alert alert-warning">Database schema is missing. Please import database/database.sql first.</div>
<?php endif; ?>

<?php if($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<?php if($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>
<div class="alert alert-info"><strong>Recommended count schedule:</strong> fast-moving items weekly or daily; cigarettes, liquor, and high-value items daily; grocery items weekly or monthly; full-store inventory monthly.</div>

<div class="card shadow-sm mb-4" id="physical-inventory"><div class="card-header"><strong>Physical Inventory Count Sheet</strong><div class="small text-muted">Review system quantities before entering actual counts below.</div></div>
  <div class="table-responsive">
    <table class="table table-sm table-striped mb-0">
      <thead>
        <tr>
          <th>Product</th>
          <th>SKU</th>
          <th>Stock</th>
          <th>Min</th>
          <th>Reorder</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($stock as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['product_name']) ?></td>
            <td><?= htmlspecialchars($r['sku'] ?? '') ?></td>
            <td><?= number_format((float)($r['stock_on_hand'] ?? 0),2) ?></td>
            <td><?= number_format((float)($r['min_stock'] ?? 0),2) ?></td>
            <td><?= number_format((float)($r['reorder_level'] ?? 0),2) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="row g-3 mb-4" id="stock-adjustment"><div class="col-lg-6">
    <div class="card shadow-sm h-100">
      <div class="card-header">Stock Adjustment After Physical Count</div>
      <div class="card-body">
        <form method="post" class="row g-3" id="physicalAdjustmentForm">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>"><input type="hidden" name="action" value="adjust">
          <div class="col-12"><label class="form-label">Product</label><select class="form-select" name="product_id" id="physical_product" required><option value="">Select product</option><?php foreach($products as $p): ?><option value="<?= (int)$p['id'] ?>" data-system-qty="<?= htmlspecialchars((string)$p['system_qty'],ENT_QUOTES) ?>"><?= htmlspecialchars($p['product_name']) ?> (<?= htmlspecialchars($p['sku']) ?>)</option><?php endforeach; ?></select></div>
          <div class="col-md-4"><label class="form-label">System Quantity</label><input class="form-control" id="physical_system_qty" value="0.00" readonly></div>
          <div class="col-md-4"><label class="form-label">Actual Quantity</label><input class="form-control" id="physical_actual_qty" name="actual_qty" type="number" min="0" step="0.01" required></div>
          <div class="col-md-4"><label class="form-label">Difference</label><input class="form-control fw-bold" id="physical_difference" value="0.00" readonly></div>
          <div class="col-md-6"><label class="form-label">Reason</label><select class="form-select" name="reason" required><option value="">Select reason</option><option value="ENCODING_ERROR">Encoding error</option><option value="COUNTING_CORRECTION">Counting correction</option><option value="MISSING_STOCK">Missing stock</option><option value="UNRECORDED_DAMAGE">Unrecorded damage</option><option value="WRONG_PACK_CONVERSION">Wrong pack conversion</option><option value="OPENING_INVENTORY_CORRECTION">Opening inventory correction</option><option value="OTHER">Other</option></select></div>
          <div class="col-md-6"><label class="form-label">Notes</label><input class="form-control" name="notes" maxlength="500"></div>
          <div class="col-12"><button class="btn btn-primary" onclick="return confirm('Apply this physical count adjustment?')">Apply Adjustment</button></div>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card shadow-sm h-100">
      <div class="card-header">Transfer Between Batches</div>
      <div class="card-body">
        <form method="post" class="row g-2">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
          <input type="hidden" name="action" value="transfer">
          <div class="col-md-6">
            <label class="form-label">Product</label>
            <select class="form-select" name="product_id" id="transfer_product" required>
              <option value="">Select product</option>
              <?php foreach($products as $p): ?>
                <option value="<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['product_name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">Qty</label>
            <input class="form-control" type="number" step="0.01" name="qty" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">From Batch</label>
            <select class="form-select" name="from_batch_id" id="transfer_from_batch" required>
              <option value="">Select batch</option>
              <?php foreach($batches as $b): ?>
                <option value="<?= (int)$b['id'] ?>" data-product-id="<?= (int)$b['product_id'] ?>">
                  <?= htmlspecialchars($b['product_name']) ?> - <?= htmlspecialchars($b['batch_no'] ?? '-') ?> (<?= htmlspecialchars($b['expiry_date'] ?? '-') ?>) Qty: <?= (float)$b['qty_on_hand'] ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">To Batch</label>
            <select class="form-select" name="to_batch_id" id="transfer_to_batch" required>
              <option value="">Select batch</option>
              <?php foreach($batches as $b): ?>
                <option value="<?= (int)$b['id'] ?>" data-product-id="<?= (int)$b['product_id'] ?>">
                  <?= htmlspecialchars($b['product_name']) ?> - <?= htmlspecialchars($b['batch_no'] ?? '-') ?> (<?= htmlspecialchars($b['expiry_date'] ?? '-') ?>) Qty: <?= (float)$b['qty_on_hand'] ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label">Notes</label>
            <input class="form-control" name="notes" placeholder="Reason for transfer">
          </div>
          <div class="col-12">
            <button class="btn btn-outline-primary">Save Transfer</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="card shadow-sm mb-4">
  <div class="card-header"><strong>Stock Adjustment History</strong><div class="small text-muted">Before quantity, actual count, difference, reason, user, and date/time.</div></div>
  <div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th>Date & Time</th><th>Product</th><th class="text-end">Before</th><th class="text-end">Actual</th><th class="text-end">Difference</th><th>Reason</th><th>User</th><th>Notes</th></tr></thead>
    <tbody><?php foreach($adjustment_history as $a): ?><tr>
      <td><?= htmlspecialchars($a['adjusted_at']) ?></td><td><div class="fw-semibold"><?= htmlspecialchars($a['product_name']) ?></div><div class="small text-muted"><?= htmlspecialchars($a['sku']) ?></div></td>
      <td class="text-end"><?= number_format((float)$a['system_qty'],2) ?></td><td class="text-end"><?= number_format((float)$a['actual_qty'],2) ?></td>
      <td class="text-end fw-bold <?= (float)$a['difference_qty']<0?'text-danger':((float)$a['difference_qty']>0?'text-success':'text-muted') ?>"><?= (float)$a['difference_qty']>0?'+':'' ?><?= number_format((float)$a['difference_qty'],2) ?></td>
      <td><?= htmlspecialchars(ucwords(strtolower(str_replace('_',' ',$a['reason'])))) ?></td><td><?= htmlspecialchars($a['adjusted_by_name']) ?></td><td><?= htmlspecialchars($a['notes']??'-') ?></td>
    </tr><?php endforeach; ?><?php if(!$adjustment_history): ?><tr><td colspan="8" class="text-center text-muted py-4">No physical-count adjustments recorded.</td></tr><?php endif; ?></tbody>
  </table></div>
</div>
<div class="card shadow-sm mb-4" id="low-stock"><div class="card-header">Low Stock Alerts</div>
  <div class="table-responsive">
    <table class="table table-sm table-striped mb-0">
      <thead>
        <tr>
          <th>Product</th>
          <th>Stock</th>
          <th>Reorder Level</th>
        </tr>
      </thead>
      <tbody>
        <?php if(!$low): ?>
          <tr><td colspan="3" class="text-muted">No low stock.</td></tr>
        <?php endif; ?>
        <?php foreach($low as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['product_name']) ?></td>
            <td><?= number_format((float)($r['stock_on_hand'] ?? 0),2) ?></td>
            <td><?= number_format((float)($r['reorder_level'] ?? 0),2) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card shadow-sm mb-4">
  <div class="card-header">Batch and Expiry Management</div>
  <div class="table-responsive">
    <table class="table table-sm table-striped mb-0">
      <thead>
        <tr>
          <th>ID</th>
          <th>Product</th>
          <th>Batch</th>
          <th>Expiry</th>
          <th>On Hand</th>
          <th>Unit Cost</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($batches_recent as $b): ?>
          <tr>
            <td><?= (int)$b['id'] ?></td>
            <td><?= htmlspecialchars($b['product_name']) ?></td>
            <td><?= htmlspecialchars($b['batch_no'] ?? '-') ?></td>
            <td><?= htmlspecialchars($b['expiry_date'] ?? '-') ?></td>
            <td><?= number_format((float)$b['qty_on_hand'],2) ?></td>
            <td><?= number_format((float)$b['unit_cost'],2) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-header">Reports</div>
  <div class="card-body">
    <a class="btn btn-outline-primary" href="reports.php?action=expiry_csv">Download Expiry Report (CSV)</a>
  </div>
</div>

<script>
  (function () {
    var product=document.getElementById('physical_product'),system=document.getElementById('physical_system_qty'),actual=document.getElementById('physical_actual_qty'),difference=document.getElementById('physical_difference');
    function updatePhysicalDifference(){if(!product||!system||!actual||!difference)return;var option=product.options[product.selectedIndex];var before=Number(option&&option.getAttribute('data-system-qty')||0);var counted=actual.value===''?before:Number(actual.value||0);var diff=counted-before;system.value=before.toFixed(2);difference.value=(diff>0?'+':'')+diff.toFixed(2);difference.classList.toggle('text-danger',diff<0);difference.classList.toggle('text-success',diff>0);}
    if(product)product.addEventListener('change',updatePhysicalDifference);if(actual)actual.addEventListener('input',updatePhysicalDifference);updatePhysicalDifference();
  })();
  (function () {
    function filterBatches(productSelectId, batchSelectId) {
      var productSelect = document.getElementById(productSelectId);
      var batchSelect = document.getElementById(batchSelectId);
      if (!productSelect || !batchSelect) return;

      var filter = function () {
        var pid = productSelect.value;
        var options = batchSelect.querySelectorAll("option[data-product-id]");
        options.forEach(function (opt) {
          opt.hidden = pid && opt.getAttribute("data-product-id") !== pid;
        });
        if (batchSelect.selectedOptions.length && batchSelect.selectedOptions[0].hidden) {
          batchSelect.value = "";
        }
      };
      productSelect.addEventListener("change", filter);
      filter();
    }

    filterBatches("adjust_product", "adjust_batch");
    filterBatches("transfer_product", "transfer_from_batch");
    filterBatches("transfer_product", "transfer_to_batch");
  })();
</script>

<?php include "_footer.php"; ?>
