<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/audit.php');
require_login();

$err=null; $ok=null;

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

if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  try{
    $u=trim($_POST['username']??'');
    $p=$_POST['password']??'';
    $type=$_POST['approval_type']??'RX_REQUIRED';
    $note=trim($_POST['note']??'');

    $stmt=$pdo->prepare("SELECT u.*, r.role_name FROM users u JOIN roles r ON r.id=u.role_id WHERE u.username=? AND u.is_active=1 LIMIT 1");
    $stmt->execute([$u]);
    $row=$stmt->fetch();
    if(!$row) throw new Exception("Approver not found.");
    if(!password_verify($p, $row['password_hash']??'')) throw new Exception("Invalid approver password.");
    if(!in_array($row['role_name'], ['pharmacist','admin'], true)) throw new Exception("Approver must be pharmacist/admin.");

    // Session approval flag (for current checkout)
    $_SESSION['pharma_approved'] = [
      'approved_by' => (int)$row['id'],
      'approval_type' => $type,
      'note' => $note,
      'at' => date('Y-m-d H:i:s')
    ];

    if ($type === 'STOCK_SHORTAGE' && !empty($_SESSION['restock_popup']['request_id'])) {
      $request_id = (int)$_SESSION['restock_popup']['request_id'];
      $approve_stmt = $pdo->prepare("
        UPDATE restock_requests
        SET status='APPROVED', approved_by=?, approved_at=NOW()
        WHERE id=? AND status='PENDING'
      ");
      $approve_stmt->execute([(int)$row['id'], $request_id]);
      unset($_SESSION['restock_popup']);
    }

    audit($pdo, (int)$row['id'], "APPROVE_SESSION", "sales", null, json_encode($_SESSION['pharma_approved']));
    $ok = $type === 'STOCK_SHORTAGE'
      ? "Approved. Restock request approved; proceed to Stock-in."
      : "Approved. You can now checkout the sale.";
  }catch(Exception $e){ $err=$e->getMessage(); }
}

include "_header.php";
?>
<h4 class="mb-3">Pharmacist Approval</h4>
<?php if($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<?php if($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

<div class="card shadow-sm">
  <div class="card-body">
    <p class="text-muted">Use pharmacist/admin credentials to approve RX/regulated items for the current sale session.</p>
    <form method="post" class="row g-2">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
      <div class="col-md-4">
        <label class="form-label">Approver Username</label>
        <input class="form-control" name="username" required value="pharma">
      </div>
      <div class="col-md-4">
        <label class="form-label">Approver Password</label>
        <input class="form-control" type="password" name="password" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Reason</label>
        <select class="form-select" name="approval_type">
          <option value="RX_REQUIRED">RX Required</option>
          <option value="REGULATED_ITEM">Regulated Item</option>
          <option value="PRICE_OVERRIDE">Price Override</option>
          <option value="VOID">Void</option>
          <option value="REFUND">Refund</option>
          <option value="STOCK_SHORTAGE">Stock Shortage / Restock</option>
        </select>
      </div>
      <div class="col-12">
        <label class="form-label">Note (optional)</label>
        <input class="form-control" name="note" placeholder="RX number / remarks">
      </div>
      <div class="col-12">
        <button class="btn btn-primary">Approve</button>
        <a class="btn btn-outline-secondary" href="pos_sale.php">Back to Sale</a>
      </div>
    </form>

    <?php if(!empty($_SESSION['pharma_approved'])): ?>
      <hr>
      <div class="alert alert-info mb-0">
        Current approval active: <?= htmlspecialchars($_SESSION['pharma_approved']['approval_type']) ?> |
        Approved at: <?= htmlspecialchars($_SESSION['pharma_approved']['at']) ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php include "_footer.php"; ?>
