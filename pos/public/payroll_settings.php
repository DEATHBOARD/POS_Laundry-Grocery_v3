<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/payroll.php');
require_role(['admin']);

$missing = payroll_missing_tables($pdo, ['payroll_settings']);
$err = null;
$ok = null;

if (!$missing) {
  $settings = $pdo->query("SELECT * FROM payroll_settings WHERE id=1")->fetch();
  if (!$settings) {
    $pdo->prepare("INSERT INTO payroll_settings(id, tax_rate, sss_rate, philhealth_rate) VALUES (1,10.00,4.50,3.00)")
        ->execute();
    $settings = $pdo->query("SELECT * FROM payroll_settings WHERE id=1")->fetch();
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  if ($missing) {
    $err = "Payroll settings table is missing.";
  } else {
    $tax = (float)($_POST['tax_rate'] ?? 0);
    $sss = (float)($_POST['sss_rate'] ?? 0);
    $phil = (float)($_POST['philhealth_rate'] ?? 0);
    $pdo->prepare("
      UPDATE payroll_settings
      SET tax_rate=?, sss_rate=?, philhealth_rate=?
      WHERE id=1
    ")->execute([$tax,$sss,$phil]);
    $ok = "Rates updated.";
    $settings = $pdo->query("SELECT * FROM payroll_settings WHERE id=1")->fetch();
  }
}

include "_header.php";
?>
<h4 class="mb-3">Payroll - Tax/SSS/PhilHealth</h4>

<?php if($missing): ?>
  <div class="alert alert-warning">
    Payroll tables are missing: <?= htmlspecialchars(implode(', ', $missing)) ?>.
    Import `pos/install/payroll_schema.sql`.
  </div>
<?php endif; ?>
<?php if($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<?php if($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

<?php if(!$missing): ?>
  <div class="card shadow-sm">
    <div class="card-header">Default Rates</div>
    <div class="card-body">
      <form method="post" class="row g-2">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
        <div class="col-md-4">
          <label class="form-label">Tax rate (%)</label>
          <input class="form-control" name="tax_rate" type="number" step="0.01" value="<?= number_format((float)$settings['tax_rate'],2,'.','') ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">SSS rate (%)</label>
          <input class="form-control" name="sss_rate" type="number" step="0.01" value="<?= number_format((float)$settings['sss_rate'],2,'.','') ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">PhilHealth rate (%)</label>
          <input class="form-control" name="philhealth_rate" type="number" step="0.01" value="<?= number_format((float)$settings['philhealth_rate'],2,'.','') ?>">
        </div>
        <div class="col-md-3 d-flex align-items-end">
          <button class="btn btn-primary w-100">Save</button>
        </div>
      </form>
    </div>
  </div>
<?php endif; ?>

<?php include "_footer.php"; ?>
