<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/audit.php');
require_once(__DIR__ . '/../lib/pricing.php');
require_once(__DIR__ . '/../lib/commerce.php');
require_role(['admin','inventory','pharmacist']);
if (($_SESSION['role'] ?? '') !== 'admin') { http_response_code(403); exit('Administrator access is required to view supplier cost information.'); }
ensure_pricing_schema($pdo);
ensure_commerce_schema($pdo);

function stockin_add_column(PDO $pdo, string $column, string $definition): void {
  $stmt=$pdo->prepare("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='inventory_batches' AND column_name=?");
  $stmt->execute([$column]);
  if(!(int)$stmt->fetchColumn()) $pdo->exec("ALTER TABLE inventory_batches ADD COLUMN ".$column." ".$definition);
}
stockin_add_column($pdo,'purchase_order_id','INT NULL AFTER supplier_id');
stockin_add_column($pdo,'invoice_no','VARCHAR(100) NULL AFTER supplier_id');
stockin_add_column($pdo,'received_date','DATE NULL AFTER purchase_date');
stockin_add_column($pdo,'received_unit',"ENUM('PIECE','PACK','CASE') NOT NULL DEFAULT 'PIECE' AFTER received_date");
stockin_add_column($pdo,'entered_qty','DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER received_unit');
stockin_add_column($pdo,'unit_multiplier','DECIMAL(12,2) NOT NULL DEFAULT 1.00 AFTER entered_qty');
stockin_add_column($pdo,'purchase_cost','DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER unit_cost');
stockin_add_column($pdo,'remarks','VARCHAR(500) NULL AFTER purchase_cost');
stockin_add_column($pdo,'received_by','INT UNSIGNED NULL AFTER remarks');

$err=null;$ok=null;
$schema_missing = false;
$stock_q = trim((string)($_GET['q'] ?? ''));
$stock_supplier = max(0, (int)($_GET['supplier'] ?? 0));
$preselected_product_id = max(0, (int)($_GET['product_id'] ?? 0));
$purchase_order_id = max(0, (int)($_POST['purchase_order_id'] ?? $_GET['po_id'] ?? 0));
$selected_po = null;
if ($purchase_order_id > 0) {
  $po_stmt=$pdo->prepare("SELECT * FROM purchase_orders WHERE id=? LIMIT 1");$po_stmt->execute([$purchase_order_id]);$selected_po=$po_stmt->fetch();
  if(!$selected_po || $selected_po['status']!=='Ordered'){$selected_po=null;$purchase_order_id=0;}
}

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

try {
  $products = $pdo->query("SELECT id, product_name FROM products WHERE is_active=1 ORDER BY product_name")->fetchAll();
  $suppliers = $pdo->query("SELECT id, supplier_name FROM suppliers WHERE is_active=1 ORDER BY supplier_name")->fetchAll();
  $selected_supplier_id=0;
  if($selected_po){foreach($suppliers as $supplier_row){if(strcasecmp(trim($supplier_row['supplier_name']),trim($selected_po['supplier_name']))===0){$selected_supplier_id=(int)$supplier_row['id'];break;}}}
} catch (PDOException $e) {
  if ((int)($e->errorInfo[1] ?? 0) === 1146) {
    $schema_missing = true;
    $products = [];
    $suppliers = [];
  } else {
    throw $e;
  }
}

if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  try{
    if ($schema_missing) {
      throw new Exception("Database schema is missing. Please import database/database.sql first.");
    }
    $product_id=(int)$_POST['product_id'];
    $barcode = trim($_POST['barcode'] ?? '');
    $scanned_product = null;
    if ($barcode !== '') {
      $scanned_product = commerce_find_by_code($pdo, $barcode);
      if (empty($scanned_product['id'])) throw new Exception("Piece, pack, carton barcode or SKU not found.");
      $product_id = (int)$scanned_product['id'];
    }
    $supplier_id = $_POST['supplier_id']!=='' ? (int)$_POST['supplier_id'] : null;    $posted_po_id=(int)($_POST['purchase_order_id']??0);$po_for_receipt=null;
    if($posted_po_id>0){$po_lock=$pdo->prepare("SELECT * FROM purchase_orders WHERE id=?");$po_lock->execute([$posted_po_id]);$po_for_receipt=$po_lock->fetch();if(!$po_for_receipt||$po_for_receipt['status']!=='Ordered')throw new Exception('Purchase order must be Ordered before receiving stock.');}
    $invoice_no = trim((string)($_POST['invoice_no'] ?? ''));
    $batch_no = trim($_POST['batch_no']) ?: null;
    $expiry = $_POST['expiry_date'] ?: null;
    $pdate = $_POST['purchase_date'] ?: null;
    $received_date = trim((string)($_POST['received_date'] ?? ''));
    $remarks = trim((string)($_POST['remarks'] ?? ''));
    $received_by = (int)($_SESSION['uid'] ?? 0);
    if (!$supplier_id) throw new Exception("Supplier is required.");
    if ($invoice_no === '') throw new Exception("Invoice or delivery receipt number is required.");
    if (mb_strlen($invoice_no) > 100 || mb_strlen($remarks) > 500) throw new Exception("Receipt number or remarks are too long.");
    if ($received_date === '') $received_date = date('Y-m-d');
    $entered_qty = (float)$_POST['qty_received'];
    $receive_unit = strtoupper(trim((string)($_POST['receive_unit'] ?? 'PIECE')));
    if ($scanned_product) $receive_unit = (string)($scanned_product['_scan_unit'] ?? $receive_unit);
    if (!in_array($receive_unit, ['PIECE','PACK','CASE'], true)) $receive_unit = 'PIECE';
    $product_stmt = $pdo->prepare("SELECT * FROM products WHERE id=? LIMIT 1");
    $product_stmt->execute([$product_id]);
    $product_for_conversion = $product_stmt->fetch();
    if (!$product_for_conversion) throw new Exception("Product not found.");
    $multiplier = commerce_multiplier($product_for_conversion, $receive_unit);
    $qty = $entered_qty * $multiplier;
    $purchase_cost = round((float)$_POST['unit_cost'], 2);
    $cost = $purchase_cost / $multiplier;
    if ($product_id <= 0) throw new Exception("Select a product or scan a valid barcode/SKU.");
    if ($qty <= 0) throw new Exception("Quantity received must be greater than zero.");
    if ($purchase_cost < 0) throw new Exception("Purchase cost cannot be negative.");
    $old_cost_stmt=$pdo->prepare("SELECT unit_cost FROM inventory_batches WHERE product_id=? AND (supplier_id <=> ?) ORDER BY purchase_date DESC,id DESC LIMIT 1");
    $old_cost_stmt->execute([$product_id,$supplier_id]);
    $old_cost_raw=$old_cost_stmt->fetchColumn();
    $old_cost=$old_cost_raw===false?null:(float)$old_cost_raw;
    $pdo->beginTransaction();
    $stmt=$pdo->prepare("INSERT INTO inventory_batches(product_id,supplier_id,purchase_order_id,invoice_no,batch_no,expiry_date,purchase_date,received_date,received_unit,entered_qty,unit_multiplier,qty_received,qty_on_hand,unit_cost,purchase_cost,remarks,received_by) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->execute([$product_id,$supplier_id,$posted_po_id?:null,$invoice_no,$batch_no,$expiry,$pdate,$received_date,$receive_unit,$entered_qty,$multiplier,$qty,$qty,$cost,$purchase_cost,$remarks?:null,$received_by?:null]);
    $bid=(int)$pdo->lastInsertId();
    record_supplier_price_change($pdo,$product_id,$supplier_id,$old_cost,$cost,'STOCK_IN',$bid,(int)($_SESSION['uid']??0));
    $pdo->prepare("UPDATE products SET cost_price=?,default_supplier_id=COALESCE(?,default_supplier_id) WHERE id=?")->execute([$cost,$supplier_id,$product_id]);
    $m=$pdo->prepare("INSERT INTO stock_movements(product_id,batch_id,movement_type,qty_change,ref_table,ref_id,notes,performed_by) VALUES (?,?, 'PURCHASE', ?, 'inventory_batches', ?, ?, ?)");
    $m->execute([$product_id,$bid,$qty,$bid,"Stock-in receipt=".$invoice_no.($remarks!==''?" remarks=".$remarks:''),$_SESSION['uid']??null]);

    // Resolve approved restock requests for this product when stock arrives.
    $resolve_stmt = $pdo->prepare("
      UPDATE restock_requests
      SET status='RESOLVED', resolved_at=NOW(), resolved_by=?, resolved_batch_id=?
      WHERE product_id=? AND status='APPROVED'
    ");
    $resolve_stmt->execute([(int)($_SESSION['uid'] ?? 0), $bid, $product_id]);

    audit($pdo, $_SESSION['uid'], "STOCK_IN", "inventory_batches", $bid, "supplier=$supplier_id receipt=$invoice_no entered_qty=$entered_qty unit=$receive_unit multiplier=$multiplier pieces=$qty purchase_cost=$purchase_cost received_date=$received_date remarks=$remarks");
    if($posted_po_id>0){$po_received=$pdo->prepare("UPDATE purchase_orders SET status='Received' WHERE id=? AND status='Ordered'");$po_received->execute([$posted_po_id]);if($po_received->rowCount()!==1)throw new Exception('Purchase order status changed before receiving.');audit($pdo,$_SESSION['uid']??null,'RECEIVE_PURCHASE_ORDER','purchase_orders',$posted_po_id,"batch=$bid pieces=$qty");}
    $pdo->commit();
    $ok=$posted_po_id>0?"Stock-in saved and purchase order marked Received.":"Stock-in saved.";
  }catch(Exception $e){
    if($pdo->inTransaction()) $pdo->rollBack();
    $err=$e->getMessage();
  }
}

$batches = [];
$stock_summary = ['batch_count' => 0, 'units_on_hand' => 0, 'inventory_value' => 0, 'expiring_count' => 0];
if (!$schema_missing) {
  try {
    $summary_row = $pdo->query("
      SELECT COUNT(*) AS batch_count, COALESCE(SUM(qty_on_hand),0) AS units_on_hand,
             COALESCE(SUM(qty_on_hand * unit_cost),0) AS inventory_value,
             SUM(CASE WHEN qty_on_hand > 0 AND expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY) THEN 1 ELSE 0 END) AS expiring_count
      FROM inventory_batches
    ")->fetch();
    if ($summary_row) $stock_summary = $summary_row;

    $batch_where = ['1=1'];
    $batch_params = [];
    if ($stock_q !== '') {
      $batch_where[] = '(p.product_name LIKE ? OR p.sku LIKE ? OR p.barcode LIKE ? OR b.batch_no LIKE ? OR b.invoice_no LIKE ? OR b.remarks LIKE ?)';
      $needle = '%' . $stock_q . '%';
      array_push($batch_params, $needle, $needle, $needle, $needle, $needle, $needle);
    }
    if ($stock_supplier > 0) {
      $batch_where[] = 'b.supplier_id = ?';
      $batch_params[] = $stock_supplier;
    }
    $batch_stmt = $pdo->prepare("
      SELECT b.id, p.product_name, p.sku, s.supplier_name, b.invoice_no, b.batch_no, b.expiry_date,
             b.received_date, b.received_unit, b.entered_qty, b.unit_multiplier, b.qty_received,
             b.qty_on_hand, b.unit_cost, b.purchase_cost, b.remarks, b.created_at,
             COALESCE(u.full_name,u.username,'Unknown') AS received_by_name
      FROM inventory_batches b
      JOIN products p ON p.id=b.product_id
      LEFT JOIN suppliers s ON s.id=b.supplier_id
      LEFT JOIN users u ON u.id=b.received_by
      WHERE " . implode(' AND ', $batch_where) . "
      ORDER BY b.created_at DESC
      LIMIT 100
    ");
    $batch_stmt->execute($batch_params);
    $batches = $batch_stmt->fetchAll();
  } catch (PDOException $e) {
    if ((int)($e->errorInfo[1] ?? 0) !== 1146) {
      throw $e;
    }
  }
}

include "_header.php";
?>
<style>
  .inventory-hero{background:linear-gradient(135deg,#0d6efd,#084298);color:#fff;border:0}
  .inventory-metric{border:0;border-left:4px solid var(--bs-primary);height:100%}
  .inventory-metric .value{font-size:1.4rem;font-weight:700}
  .inventory-table th{white-space:nowrap;font-size:.75rem;text-transform:uppercase;letter-spacing:.035em;color:#6c757d}
  .inventory-table td{vertical-align:middle}
</style>
<div class="card inventory-hero shadow-sm mb-3">
  <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div><div class="text-white-50 small text-uppercase fw-semibold">Inventory workspace</div><h3 class="mb-1">Stock-in</h3><p class="mb-0 text-white-50">Receive deliveries, track batches, and monitor inventory value.</p></div>
    <div class="d-flex gap-2"><a class="btn btn-light" href="products.php"><i class="bi bi-box-seam me-1"></i>Products</a><button class="btn btn-warning" type="button" data-bs-toggle="modal" data-bs-target="#addBatchModal" <?= $schema_missing ? 'disabled' : '' ?>><i class="bi bi-plus-lg me-1"></i>Receive stock</button></div>
  </div>
</div>
<?php if($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<?php if($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>
<?php if($selected_po): ?><div class="alert alert-info"><strong>Receiving PO <?=htmlspecialchars($selected_po['po_number'])?></strong> from <?=htmlspecialchars($selected_po['supplier_name'])?>. Saving this stock-in will mark the PO Received.</div><?php endif; ?>
<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3"><div class="card inventory-metric shadow-sm"><div class="card-body"><div class="small text-muted">Total batches</div><div class="value"><?= number_format((float)$stock_summary['batch_count']) ?></div></div></div></div>
  <div class="col-6 col-xl-3"><div class="card inventory-metric shadow-sm"><div class="card-body"><div class="small text-muted">Units on hand</div><div class="value"><?= number_format((float)$stock_summary['units_on_hand'],2) ?></div></div></div></div>
  <div class="col-6 col-xl-3"><div class="card inventory-metric shadow-sm"><div class="card-body"><div class="small text-muted">Inventory value</div><div class="value"><?= number_format((float)$stock_summary['inventory_value'],2) ?></div></div></div></div>
  <div class="col-6 col-xl-3"><div class="card inventory-metric shadow-sm"><div class="card-body"><div class="small text-muted">Expiring in 30 days</div><div class="value"><?= number_format((float)$stock_summary['expiring_count']) ?></div></div></div></div>
</div>

<div class="modal fade" id="addBatchModal" tabindex="-1" aria-labelledby="addBatchModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addBatchModalLabel">Add Batch</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="post">
        <div class="modal-body">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
          <input type="hidden" name="purchase_order_id" value="<?= (int)$purchase_order_id ?>">
          <div class="row g-2">
            <div class="col-md-6">
              <label class="form-label">Product</label>
              <select class="form-select" name="product_id" required>
                <option value="">Select product</option>
                <?php foreach($products as $p): ?>
                  <option value="<?= (int)$p['id'] ?>"<?= $preselected_product_id === (int)$p['id'] ? ' selected' : '' ?>><?= htmlspecialchars($p['product_name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Supplier</label>
              <select class="form-select" name="supplier_id" required>
                <option value="">Select supplier</option>
                <?php foreach($suppliers as $s): ?>
                  <option value="<?= (int)$s['id'] ?>"<?= $selected_supplier_id === (int)$s['id'] ? ' selected' : '' ?>><?= htmlspecialchars($s['supplier_name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Barcode / SKU (optional)</label>
              <input class="form-control" name="barcode" placeholder="Scan barcode or type SKU">
            </div>
            <div class="col-md-4"><label class="form-label">Invoice / Delivery Receipt No.</label><input class="form-control" name="invoice_no" maxlength="100" value="<?=htmlspecialchars($selected_po['po_number']??'')?>" required></div>
            <div class="col-md-4"><label class="form-label">Batch/Lot No.</label><input class="form-control" name="batch_no"></div>
            <div class="col-md-4"><label class="form-label">Purchase Date</label><input class="form-control" type="date" name="purchase_date"></div>
            <div class="col-md-4"><label class="form-label">Expiry Date</label><input class="form-control" type="date" name="expiry_date"></div>
            <div class="col-md-4"><label class="form-label">Date Received</label><input class="form-control" type="date" name="received_date" value="<?= htmlspecialchars(date('Y-m-d')) ?>" required></div>
            <div class="col-md-4"><label class="form-label">Receive as</label><select class="form-select" name="receive_unit"><option value="PIECE">Piece</option><option value="PACK">Pack</option></select></div>
            <div class="col-md-4"><label class="form-label">Quantity received</label><input class="form-control" type="number" min="0.01" step="0.01" name="qty_received" required><div class="form-text">Converted to pieces automatically.</div></div>
            <div class="col-md-4"><label class="form-label">Purchase Cost</label><input class="form-control" type="number" step="0.01" name="unit_cost" min="0" required><div class="form-text">Cost per selected piece or pack; normalized per piece automatically.</div></div>
            <div class="col-md-8"><label class="form-label">Remarks</label><textarea class="form-control" name="remarks" maxlength="500" rows="2" placeholder="Delivery condition, discrepancy, or other notes"></textarea></div>
            <div class="col-md-4"><label class="form-label">Received By</label><input class="form-control" value="<?= htmlspecialchars((string)($_SESSION['full_name'] ?? $_SESSION['username'] ?? 'Current user')) ?>" readonly><div class="form-text">Recorded from the signed-in account.</div></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button class="btn btn-primary">Save Stock-in</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-header bg-white py-3">
    <div class="d-flex flex-column flex-xl-row justify-content-between gap-3 align-items-xl-center">
      <div><h5 class="mb-0">Recent batches</h5><div class="small text-muted">Newest receipts first - up to 100 records</div></div>
      <form class="row g-2" method="get">
        <div class="col"><input class="form-control" name="q" value="<?= htmlspecialchars($stock_q) ?>" placeholder="Product, receipt, batch or remarks"></div>
        <div class="col-auto"><select class="form-select" name="supplier"><option value="0">All suppliers</option><?php foreach($suppliers as $s): ?><option value="<?= (int)$s['id'] ?>"<?= $stock_supplier === (int)$s['id'] ? ' selected' : '' ?>><?= htmlspecialchars($s['supplier_name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-auto"><button class="btn btn-outline-primary">Filter</button> <a class="btn btn-outline-secondary" href="stockin.php">Reset</a></div>
      </form>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0 inventory-table">
      <thead><tr><th>Product</th><th>Supplier</th><th>Receipt / Batch</th><th>Quantity</th><th class="text-end">Purchase Cost</th><th>Date Received</th><th class="text-end">On Hand</th><th>Received By</th><th>Remarks</th></tr></thead>
      <tbody>
        <?php foreach($batches as $b): ?>
          <tr>
            <td><div class="fw-semibold"><?= htmlspecialchars($b['product_name']) ?></div><div class="small text-muted"><?= htmlspecialchars($b['sku']) ?></div></td>
            <td><?= htmlspecialchars($b['supplier_name'] ?? '-') ?></td>
            <td><div class="fw-semibold"><?= htmlspecialchars($b['invoice_no'] ?? '-') ?></div><div class="small text-muted">Batch: <?= htmlspecialchars($b['batch_no'] ?? '-') ?></div></td>
            <td><div><?= number_format((float)$b['entered_qty'],2) ?> <?= htmlspecialchars(strtolower((string)$b['received_unit'])) ?></div><div class="small text-muted"><?= number_format((float)$b['qty_received'],2) ?> piece(s)</div></td>
            <td class="text-end"><div>&#8369;<?= number_format((float)$b['purchase_cost'],2) ?> / <?= htmlspecialchars(strtolower((string)$b['received_unit'])) ?></div><div class="small text-muted">&#8369;<?= number_format((float)$b['unit_cost'],2) ?> / piece</div></td>
            <td><?= htmlspecialchars((string)($b['received_date'] ?? date('Y-m-d',strtotime($b['created_at'])))) ?></td>
            <td class="text-end fw-semibold"><?= number_format((float)$b['qty_on_hand'],2) ?></td>
            <td><?= htmlspecialchars($b['received_by_name']) ?></td>
            <td><span class="d-inline-block text-truncate" style="max-width:180px" title="<?= htmlspecialchars((string)($b['remarks'] ?? ''),ENT_QUOTES) ?>"><?= htmlspecialchars($b['remarks'] ?? '-') ?></span></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$batches): ?><tr><td colspan="9" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-2 d-block mb-2"></i>No stock-in batches match your filters.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if ($preselected_product_id > 0 && !$schema_missing): ?>
<script>
  window.addEventListener('load', function () {
    var modalElement = document.getElementById('addBatchModal');
    if (modalElement && window.bootstrap) bootstrap.Modal.getOrCreateInstance(modalElement).show();
  });
</script>
<?php endif; ?>
<?php include "_footer.php"; ?>
