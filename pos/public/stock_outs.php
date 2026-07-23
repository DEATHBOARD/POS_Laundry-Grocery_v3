<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/audit.php');
require_once(__DIR__ . '/../lib/commerce.php');
require_login();
$role=(string)($_SESSION['role']??'');
if(!in_array($role,['admin','inventory','pharmacist'],true)){http_response_code(403);exit('Inventory access is required.');}
ensure_commerce_schema($pdo);

$pdo->exec("CREATE TABLE IF NOT EXISTS manual_stock_outs(
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,product_id INT UNSIGNED NOT NULL,batch_id BIGINT UNSIGNED NOT NULL,
 entered_qty DECIMAL(12,2) NOT NULL,unit_type ENUM('PIECE','PACK') NOT NULL DEFAULT 'PIECE',unit_multiplier DECIMAL(12,2) NOT NULL DEFAULT 1,piece_qty DECIMAL(12,2) NOT NULL,
 reason ENUM('STORE_USE','PERSONAL_USE','FREE_ITEM','DONATION','BRANCH_TRANSFER','MISSING_ITEM','SPOILAGE','DAMAGED_ITEM','EXPIRED_ITEM','RETURNED_TO_SUPPLIER','OTHER') NOT NULL,
 remarks VARCHAR(500) NOT NULL,reference_no VARCHAR(100) NULL,unit_cost DECIMAL(12,2) NOT NULL DEFAULT 0,total_cost DECIMAL(12,2) NOT NULL DEFAULT 0,
 created_by INT UNSIGNED NULL,created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY(id),KEY idx_mso_product(product_id),KEY idx_mso_batch(batch_id),KEY idx_mso_date(created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$reasons=['STORE_USE'=>'Store use','PERSONAL_USE'=>'Personal use','FREE_ITEM'=>'Free item','DONATION'=>'Donation','BRANCH_TRANSFER'=>'Transfer to another branch','MISSING_ITEM'=>'Missing item','SPOILAGE'=>'Spoilage','DAMAGED_ITEM'=>'Damaged item','EXPIRED_ITEM'=>'Expired item','RETURNED_TO_SUPPLIER'=>'Returned to supplier','OTHER'=>'Other'];
$err=null;$ok=null;$uid=(int)($_SESSION['uid']??0);
if($_SERVER['REQUEST_METHOD']==='POST'){
 csrf_check();
 try{
  $batchId=(int)($_POST['batch_id']??0);$entered=round((float)($_POST['quantity']??0),2);
  $unit=strtoupper((string)($_POST['unit_type']??'PIECE'));$reason=strtoupper((string)($_POST['reason']??''));
  $remarks=trim((string)($_POST['remarks']??''));$reference=trim((string)($_POST['reference_no']??''));
  if($batchId<=0||$entered<=0)throw new Exception('Batch and quantity are required.');
  if(!in_array($unit,['PIECE','PACK'],true))throw new Exception('Invalid unit type.');
  if(!isset($reasons[$reason]))throw new Exception('Stock-out reason is required.');
  if($remarks==='')throw new Exception('Remarks are required.');
  if(mb_strlen($remarks)>500||mb_strlen($reference)>100)throw new Exception('Remarks or reference are too long.');

  $pdo->beginTransaction();
  $stmt=$pdo->prepare("SELECT b.*,p.product_name,p.pieces_per_pack FROM inventory_batches b JOIN products p ON p.id=b.product_id WHERE b.id=? FOR UPDATE");
  $stmt->execute([$batchId]);$batch=$stmt->fetch();if(!$batch)throw new Exception('Batch not found.');
  $mult=$unit==='PACK'?max(1,(float)$batch['pieces_per_pack']):1;$pieces=$entered*$mult;
  if((float)$batch['qty_on_hand']<$pieces)throw new Exception('Stock-out quantity exceeds available batch stock.');
  $deduct=$pdo->prepare("UPDATE inventory_batches SET qty_on_hand=qty_on_hand-? WHERE id=? AND qty_on_hand>=?");
  $deduct->execute([$pieces,$batchId,$pieces]);if($deduct->rowCount()!==1)throw new Exception('Stock changed. Try again.');
  $cost=(float)$batch['unit_cost'];$total=$pieces*$cost;
  $ins=$pdo->prepare("INSERT INTO manual_stock_outs(product_id,batch_id,entered_qty,unit_type,unit_multiplier,piece_qty,reason,remarks,reference_no,unit_cost,total_cost,created_by) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)");
  $ins->execute([(int)$batch['product_id'],$batchId,$entered,$unit,$mult,$pieces,$reason,$remarks,$reference?:null,$cost,$total,$uid]);
  $id=(int)$pdo->lastInsertId();
  $note="Manual stock out #$id: {$reasons[$reason]} - $remarks".($reference!==''?" ref=$reference":'');
  $pdo->prepare("INSERT INTO stock_movements(product_id,batch_id,movement_type,qty_change,ref_table,ref_id,notes,performed_by) VALUES(?,?,'MANUAL_STOCK_OUT',?,'manual_stock_outs',?,?,?)")
   ->execute([(int)$batch['product_id'],$batchId,-$pieces,$id,$note,$uid]);
  audit($pdo,$uid,'MANUAL_STOCK_OUT','manual_stock_outs',$id,"product={$batch['product_name']} pieces=$pieces reason=$reason cost=$total");
  $pdo->commit();$ok='Manual stock out recorded. '.number_format($pieces,2).' piece(s) deducted.';
 }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$err=$e->getMessage();}
}
$batches=$pdo->query("SELECT b.id,b.batch_no,b.qty_on_hand,p.product_name,p.sku,p.pieces_per_pack FROM inventory_batches b JOIN products p ON p.id=b.product_id WHERE p.is_active=1 AND b.qty_on_hand>0 ORDER BY p.product_name,b.id")->fetchAll();
$rows=$pdo->query("SELECT m.*,p.product_name,p.sku,b.batch_no,COALESCE(u.full_name,u.username,'Unknown') user_name FROM manual_stock_outs m JOIN products p ON p.id=m.product_id JOIN inventory_batches b ON b.id=m.batch_id LEFT JOIN users u ON u.id=m.created_by ORDER BY m.created_at DESC,m.id DESC LIMIT 250")->fetchAll();
include '_header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><div><h3 class="mb-1">Manual Stock Out</h3><div class="text-muted">Use when inventory leaves the store without a normal POS sale.</div></div><a class="btn btn-outline-secondary" href="inventory.php">Inventory</a></div>
<?php if($err):?><div class="alert alert-danger"><?=htmlspecialchars($err)?></div><?php endif;?><?php if($ok):?><div class="alert alert-success"><?=htmlspecialchars($ok)?></div><?php endif;?>
<div class="alert alert-warning"><strong>BO is separate:</strong> supplier-return BO items must be recorded under <a href="bad_orders.php" class="alert-link">BO / Supplier Return</a>.</div>
<div class="card shadow-sm mb-4"><div class="card-header bg-white"><h5 class="mb-0">Record Manual Stock Out</h5></div><div class="card-body">
<?php if(!$batches):?><div class="alert alert-warning mb-0">No batch with available stock.</div><?php else:?><form method="post" class="row g-3">
<input type="hidden" name="csrf" value="<?=htmlspecialchars(csrf_token())?>">
<div class="col-lg-5"><label class="form-label">Product / Batch</label><select class="form-select" name="batch_id" required><option value="">Select batch</option><?php foreach($batches as $b):?><option value="<?=(int)$b['id']?>"><?=htmlspecialchars($b['product_name'])?> · <?=htmlspecialchars($b['batch_no']??'No batch')?> · <?=number_format((float)$b['qty_on_hand'],2)?> pcs</option><?php endforeach;?></select></div>
<div class="col-6 col-lg-2"><label class="form-label">Quantity</label><input class="form-control" name="quantity" type="number" min=".01" step=".01" required></div>
<div class="col-6 col-lg-2"><label class="form-label">Unit</label><select class="form-select" name="unit_type"><option value="PIECE">Piece</option><option value="PACK">Pack</option></select></div>
<div class="col-lg-3"><label class="form-label">Reason</label><select class="form-select" name="reason" required><option value="">Select reason</option><?php foreach($reasons as $value=>$label):?><option value="<?=htmlspecialchars($value)?>"><?=htmlspecialchars($label)?></option><?php endforeach;?></select></div>
<div class="col-lg-4"><label class="form-label">Reference No. (optional)</label><input class="form-control" name="reference_no" maxlength="100"></div>
<div class="col-lg-8"><label class="form-label">Remarks</label><input class="form-control" name="remarks" maxlength="500" required placeholder="Required details explaining this stock out"></div>
<div class="col-12"><button class="btn btn-danger" onclick="return confirm('Deduct this manual stock out from inventory?')">Record Stock Out</button></div>
</form><?php endif;?></div></div>
<div class="card shadow-sm"><div class="card-header bg-white"><h5 class="mb-0">Manual Stock Out History</h5></div><div class="table-responsive"><table class="table table-hover align-middle mb-0">
<thead><tr><th>Date & Time</th><th>Product / Batch</th><th>Quantity</th><th>Reason</th><th>Remarks</th><th>Reference</th><th class="text-end">Cost</th><th>User</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><?=htmlspecialchars($r['created_at'])?></td><td><div class="fw-semibold"><?=htmlspecialchars($r['product_name'])?></div><div class="small text-muted"><?=htmlspecialchars($r['batch_no']??'-')?></div></td>
<td><?=number_format((float)$r['entered_qty'],2)?> <?=htmlspecialchars(strtolower($r['unit_type']))?><div class="small text-muted"><?=number_format((float)$r['piece_qty'],2)?> pcs</div></td>
<td><span class="badge bg-secondary"><?=htmlspecialchars($reasons[$r['reason']]??$r['reason'])?></span></td><td><?=htmlspecialchars($r['remarks'])?></td><td><?=htmlspecialchars($r['reference_no']??'-')?></td><td class="text-end">&#8369;<?=number_format((float)$r['total_cost'],2)?></td><td><?=htmlspecialchars($r['user_name'])?></td></tr>
<?php endforeach;?><?php if(!$rows):?><tr><td colspan="8" class="text-center text-muted py-4">No manual stock outs recorded.</td></tr><?php endif;?></tbody></table></div></div>
<?php include '_footer.php';?>