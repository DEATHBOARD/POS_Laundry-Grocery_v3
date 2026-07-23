<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/audit.php');
require_once(__DIR__ . '/../lib/commerce.php');
require_login();

$role=(string)($_SESSION['role']??'');
if(!in_array($role,['admin','inventory','pharmacist'],true)){http_response_code(403);exit('Inventory access is required.');}
ensure_commerce_schema($pdo);

$pdo->exec("CREATE TABLE IF NOT EXISTS supplier_returns(
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,product_id INT UNSIGNED NOT NULL,batch_id BIGINT UNSIGNED NOT NULL,supplier_id INT UNSIGNED NOT NULL,
 entered_qty DECIMAL(12,2) NOT NULL,unit_type ENUM('PIECE','PACK') NOT NULL DEFAULT 'PIECE',unit_multiplier DECIMAL(12,2) NOT NULL DEFAULT 1,
 piece_qty DECIMAL(12,2) NOT NULL,deduction_timing ENUM('IMMEDIATE','ON_RETURN') NOT NULL DEFAULT 'IMMEDIATE',
 status ENUM('FOR_RETURN','AWAITING_SUPPLIER','RETURNED_TO_SUPPLIER','REPLACED','CREDITED','REFUNDED','REJECTED_BY_SUPPLIER') NOT NULL DEFAULT 'FOR_RETURN',
 sellable_deducted TINYINT(1) NOT NULL DEFAULT 0,holding_qty DECIMAL(12,2) NOT NULL DEFAULT 0,unit_cost DECIMAL(12,2) NOT NULL DEFAULT 0,total_cost DECIMAL(12,2) NOT NULL DEFAULT 0,
 reference_no VARCHAR(100) NULL,remarks VARCHAR(500) NULL,created_by INT UNSIGNED NULL,created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,updated_by INT UNSIGNED NULL,updated_at DATETIME NULL,
 PRIMARY KEY(id),KEY idx_sr_status(status),KEY idx_sr_product(product_id),KEY idx_sr_supplier(supplier_id),KEY idx_sr_batch(batch_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$pdo->exec("CREATE TABLE IF NOT EXISTS supplier_return_status_history(
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,supplier_return_id BIGINT UNSIGNED NOT NULL,old_status VARCHAR(40) NULL,new_status VARCHAR(40) NOT NULL,
 notes VARCHAR(500) NULL,changed_by INT UNSIGNED NULL,changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY(id),KEY idx_sr_history_return(supplier_return_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

function sr_move(PDO $pdo,array $r,string $type,float $qty,string $note,int $uid):void{
 $pdo->prepare("INSERT INTO stock_movements(product_id,batch_id,movement_type,qty_change,ref_table,ref_id,notes,performed_by) VALUES(?,?,?,?, 'supplier_returns',?,?,?)")
   ->execute([(int)$r['product_id'],(int)$r['batch_id'],$type,$qty,(int)$r['id'],$note,$uid]);
}
function sr_deduct(PDO $pdo,array $r,int $uid,string $type='SUPPLIER_RETURN'):void{
 $qty=(float)$r['piece_qty'];
 $stmt=$pdo->prepare("UPDATE inventory_batches SET qty_on_hand=qty_on_hand-? WHERE id=? AND qty_on_hand>=?");
 $stmt->execute([$qty,(int)$r['batch_id'],$qty]);
 if($stmt->rowCount()!==1)throw new Exception('Insufficient or changed batch stock.');
 sr_move($pdo,$r,$type,-$qty,"BO supplier return #{$r['id']}",$uid);
}
function sr_label(string $status):string{return ucwords(strtolower(str_replace('_',' ',$status)));}

$err=null;$ok=null;$uid=(int)($_SESSION['uid']??0);
if($_SERVER['REQUEST_METHOD']==='POST'){
 csrf_check();
 try{
  $action=(string)($_POST['action']??'');
  if($action==='create'){
   $batchId=(int)($_POST['batch_id']??0);$supplierId=(int)($_POST['supplier_id']??0);
   $entered=round((float)($_POST['quantity']??0),2);$unit=strtoupper((string)($_POST['unit_type']??'PIECE'));
   $timing=strtoupper((string)($_POST['deduction_timing']??'IMMEDIATE'));
   $ref=trim((string)($_POST['reference_no']??''));$remarks=trim((string)($_POST['remarks']??''));
   if($batchId<=0||$supplierId<=0||$entered<=0)throw new Exception('Supplier, batch, and quantity are required.');
   if(!in_array($unit,['PIECE','PACK'],true)||!in_array($timing,['IMMEDIATE','ON_RETURN'],true))throw new Exception('Invalid unit or deduction rule.');
   if(mb_strlen($ref)>100||mb_strlen($remarks)>500)throw new Exception('Reference or remarks are too long.');

   $pdo->beginTransaction();
   $q=$pdo->prepare("SELECT b.*,p.product_name,p.pieces_per_pack FROM inventory_batches b JOIN products p ON p.id=b.product_id WHERE b.id=? FOR UPDATE");
   $q->execute([$batchId]);$batch=$q->fetch();if(!$batch)throw new Exception('Batch not found.');
   $mult=$unit==='PACK'?max(1,(float)$batch['pieces_per_pack']):1;$pieces=$entered*$mult;
   if((float)$batch['qty_on_hand']<$pieces)throw new Exception('BO quantity exceeds sellable batch stock.');
   $cost=(float)$batch['unit_cost'];$immediate=$timing==='IMMEDIATE';
   $ins=$pdo->prepare("INSERT INTO supplier_returns(product_id,batch_id,supplier_id,entered_qty,unit_type,unit_multiplier,piece_qty,deduction_timing,sellable_deducted,holding_qty,unit_cost,total_cost,reference_no,remarks,created_by) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
   $ins->execute([(int)$batch['product_id'],$batchId,$supplierId,$entered,$unit,$mult,$pieces,$timing,$immediate?1:0,$immediate?$pieces:0,$cost,$pieces*$cost,$ref?:null,$remarks?:null,$uid]);
   $id=(int)$pdo->lastInsertId();$r=['id'=>$id,'product_id'=>$batch['product_id'],'batch_id'=>$batchId,'piece_qty'=>$pieces];
   if($immediate)sr_deduct($pdo,$r,$uid,'BO_HOLD');
   $pdo->prepare("INSERT INTO supplier_return_status_history(supplier_return_id,old_status,new_status,notes,changed_by) VALUES(?,NULL,'FOR_RETURN',?,?)")->execute([$id,$remarks?:null,$uid]);
   audit($pdo,$uid,'CREATE_SUPPLIER_RETURN','supplier_returns',$id,"timing=$timing pieces=$pieces holding=".($immediate?$pieces:0));
   $pdo->commit();$ok='BO marked For Return.';
  }

  if($action==='status'){
   $id=(int)($_POST['id']??0);$new=strtoupper((string)($_POST['new_status']??''));$notes=trim((string)($_POST['status_notes']??''));
   $allowed=['AWAITING_SUPPLIER','RETURNED_TO_SUPPLIER','REPLACED','CREDITED','REFUNDED','REJECTED_BY_SUPPLIER'];
   if($id<=0||!in_array($new,$allowed,true))throw new Exception('Invalid supplier return status.');
   $pdo->beginTransaction();
   $q=$pdo->prepare("SELECT sr.*,p.product_name FROM supplier_returns sr JOIN products p ON p.id=sr.product_id WHERE sr.id=? FOR UPDATE");$q->execute([$id]);$r=$q->fetch();if(!$r)throw new Exception('Supplier return not found.');
   $old=(string)$r['status'];$transitions=['FOR_RETURN'=>['AWAITING_SUPPLIER','RETURNED_TO_SUPPLIER','REJECTED_BY_SUPPLIER'],'AWAITING_SUPPLIER'=>['RETURNED_TO_SUPPLIER','REJECTED_BY_SUPPLIER'],'RETURNED_TO_SUPPLIER'=>['REPLACED','CREDITED','REFUNDED','REJECTED_BY_SUPPLIER']];
   if(!isset($transitions[$old]))throw new Exception('This supplier return is already resolved.');if(!in_array($new,$transitions[$old],true))throw new Exception('Invalid status transition.');
   $deducted=(int)$r['sellable_deducted']===1;$holding=(float)$r['holding_qty'];
   if(!$deducted&&$new==='RETURNED_TO_SUPPLIER'){sr_deduct($pdo,$r,$uid,'SUPPLIER_RETURN');$deducted=true;}
   if(in_array($new,['RETURNED_TO_SUPPLIER','CREDITED','REFUNDED'],true))$holding=0;
   if($new==='REPLACED'){$pdo->prepare("UPDATE inventory_batches SET qty_on_hand=qty_on_hand+? WHERE id=?")->execute([(float)$r['piece_qty'],(int)$r['batch_id']]);sr_move($pdo,$r,'REPLACEMENT_RECEIPT',(float)$r['piece_qty'],"Replacement for BO supplier return #$id",$uid);$holding=0;}
   if($new==='REJECTED_BY_SUPPLIER'&&$deducted)$holding=(float)$r['piece_qty'];
   $pdo->prepare("UPDATE supplier_returns SET status=?,sellable_deducted=?,holding_qty=?,updated_by=?,updated_at=NOW() WHERE id=?")->execute([$new,$deducted?1:0,$holding,$uid,$id]);$pdo->prepare("INSERT INTO supplier_return_status_history(supplier_return_id,old_status,new_status,notes,changed_by) VALUES(?,?,?,?,?)")->execute([$id,$old,$new,$notes?:null,$uid]);audit($pdo,$uid,'UPDATE_SUPPLIER_RETURN_STATUS','supplier_returns',$id,"$old=>$new holding=$holding");$pdo->commit();$ok='Supplier return updated to '.sr_label($new).'.';
  } }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$err=$e->getMessage();}
}

$batches=$pdo->query("SELECT b.id,b.product_id,b.supplier_id,b.batch_no,b.qty_on_hand,p.product_name,p.pieces_per_pack FROM inventory_batches b JOIN products p ON p.id=b.product_id WHERE p.is_active=1 AND b.qty_on_hand>0 ORDER BY p.product_name,b.id")->fetchAll();
$suppliers=$pdo->query("SELECT id,supplier_name FROM suppliers WHERE is_active=1 ORDER BY supplier_name")->fetchAll();
$rows=$pdo->query("SELECT sr.*,p.product_name,b.batch_no,s.supplier_name,COALESCE(u.full_name,u.username,'Unknown') created_by_name FROM supplier_returns sr JOIN products p ON p.id=sr.product_id JOIN inventory_batches b ON b.id=sr.batch_id JOIN suppliers s ON s.id=sr.supplier_id LEFT JOIN users u ON u.id=sr.created_by ORDER BY sr.created_at DESC,sr.id DESC LIMIT 250")->fetchAll();
include '_header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><div><h3 class="mb-1">BO / Supplier Return</h3><div class="text-muted">Track supplier-return stock separately from ordinary damaged-stock wastage.</div></div><a class="btn btn-outline-secondary" href="inventory.php">Inventory</a></div>
<?php if($err):?><div class="alert alert-danger"><?=htmlspecialchars($err)?></div><?php endif;?><?php if($ok):?><div class="alert alert-success"><?=htmlspecialchars($ok)?></div><?php endif;?>
<div class="card shadow-sm mb-4"><div class="card-header bg-white"><h5 class="mb-0">Identify BO for Supplier Return</h5></div><div class="card-body">
<?php if(!$batches):?><div class="alert alert-warning mb-0">No sellable batch stock is available.</div><?php else:?><form method="post" class="row g-3">
<input type="hidden" name="csrf" value="<?=htmlspecialchars(csrf_token())?>"><input type="hidden" name="action" value="create">
<div class="col-lg-4"><label class="form-label">Product / Batch</label><select class="form-select" name="batch_id" required><option value="">Select batch</option><?php foreach($batches as $b):?><option value="<?=(int)$b['id']?>"><?=htmlspecialchars($b['product_name'])?> · <?=htmlspecialchars($b['batch_no']??'No batch')?> · <?=number_format((float)$b['qty_on_hand'],2)?> pcs</option><?php endforeach;?></select></div>
<div class="col-lg-3"><label class="form-label">Supplier</label><select class="form-select" name="supplier_id" required><option value="">Select supplier</option><?php foreach($suppliers as $s):?><option value="<?=(int)$s['id']?>"><?=htmlspecialchars($s['supplier_name'])?></option><?php endforeach;?></select></div>
<div class="col-6 col-lg-1"><label class="form-label">Qty</label><input class="form-control" type="number" name="quantity" min=".01" step=".01" required></div>
<div class="col-6 col-lg-2"><label class="form-label">Unit</label><select class="form-select" name="unit_type"><option value="PIECE">Piece</option><option value="PACK">Pack</option></select></div>
<div class="col-lg-2"><label class="form-label">Reference</label><input class="form-control" name="reference_no" maxlength="100"></div>
<div class="col-lg-5"><label class="form-label">Inventory Rule</label><select class="form-select" name="deduction_timing"><option value="IMMEDIATE">Deduct now → BO holding stock</option><option value="ON_RETURN">Deduct only when physically returned</option></select></div>
<div class="col-lg-7"><label class="form-label">Remarks</label><input class="form-control" name="remarks" maxlength="500"></div>
<div class="col-12"><button class="btn btn-primary" onclick="return confirm('Create this BO supplier return?')">Mark For Return</button></div></form><?php endif;?>
</div></div>
<div class="card shadow-sm"><div class="card-header bg-white"><h5 class="mb-0">Supplier Return Register</h5></div><div class="table-responsive"><table class="table table-hover align-middle mb-0">
<thead><tr><th>Date</th><th>Product / Supplier</th><th>Quantity</th><th>Inventory</th><th>Status</th><th>Cost</th><th>Reference / Remarks</th><th>Update Status</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr>
<td><?=htmlspecialchars($r['created_at'])?><div class="small text-muted"><?=htmlspecialchars($r['created_by_name'])?></div></td>
<td><div class="fw-semibold"><?=htmlspecialchars($r['product_name'])?></div><div class="small"><?=htmlspecialchars($r['supplier_name'])?> · Batch <?=htmlspecialchars($r['batch_no']??'-')?></div></td>
<td><?=number_format((float)$r['entered_qty'],2)?> <?=htmlspecialchars(strtolower($r['unit_type']))?><div class="small text-muted"><?=number_format((float)$r['piece_qty'],2)?> pcs</div></td>
<td><div><?=htmlspecialchars($r['deduction_timing']==='IMMEDIATE'?'Deducted immediately':'Deduct on return')?></div><div class="small text-muted">BO holding: <?=number_format((float)$r['holding_qty'],2)?> pcs</div></td>
<td><span class="badge bg-<?=in_array($r['status'],['REPLACED','CREDITED','REFUNDED'],true)?'success':($r['status']==='REJECTED_BY_SUPPLIER'?'danger':'warning text-dark')?>"><?=htmlspecialchars(sr_label($r['status']))?></span></td>
<td>&#8369;<?=number_format((float)$r['total_cost'],2)?></td><td><div><?=htmlspecialchars($r['reference_no']??'-')?></div><div class="small text-muted"><?=htmlspecialchars($r['remarks']??'-')?></div></td>
<td><?php $next=['FOR_RETURN'=>['AWAITING_SUPPLIER'=>'Awaiting Supplier','RETURNED_TO_SUPPLIER'=>'Returned to Supplier','REJECTED_BY_SUPPLIER'=>'Rejected by Supplier'],'AWAITING_SUPPLIER'=>['RETURNED_TO_SUPPLIER'=>'Returned to Supplier','REJECTED_BY_SUPPLIER'=>'Rejected by Supplier'],'RETURNED_TO_SUPPLIER'=>['REPLACED'=>'Replaced / Exchanged','CREDITED'=>'Credited','REFUNDED'=>'Refunded','REJECTED_BY_SUPPLIER'=>'Rejected by Supplier']][$r['status']]??[]; if($next):?><form method="post" class="d-flex gap-1"><input type="hidden" name="csrf" value="<?=htmlspecialchars(csrf_token())?>"><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?=(int)$r['id']?>"><select class="form-select form-select-sm" name="new_status" required><?php foreach($next as $value=>$label):?><option value="<?=htmlspecialchars($value)?>"><?=htmlspecialchars($label)?></option><?php endforeach;?></select><input class="form-control form-control-sm" name="status_notes" placeholder="Notes"><button class="btn btn-sm btn-outline-primary">Save</button></form><?php else:?><span class="text-muted small">Resolved</span><?php endif;?></td>
</tr><?php endforeach;?><?php if(!$rows):?><tr><td colspan="8" class="text-center text-muted py-4">No supplier returns recorded.</td></tr><?php endif;?>
</tbody></table></div></div>
<?php include '_footer.php';?>