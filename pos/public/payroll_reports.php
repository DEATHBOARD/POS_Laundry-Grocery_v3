<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/payroll.php');
require_login();

$is_admin = payroll_is_admin();
$missing = payroll_missing_tables($pdo, ['payroll_runs', 'payroll_payslips', 'payroll_periods']);

$rows = [];
if (!$missing) {
  if ($is_admin) {
    $rows = $pdo->query("
      SELECT p.period_name, p.start_date, p.end_date,
        COUNT(ps.id) AS slip_count,
        SUM(ps.gross_pay) AS total_gross,
        SUM(ps.net_pay) AS total_net
      FROM payroll_payslips ps
      JOIN payroll_runs r ON r.id = ps.run_id
      JOIN payroll_periods p ON p.id = r.period_id
      GROUP BY p.id, p.period_name, p.start_date, p.end_date
      ORDER BY p.start_date DESC
    ")->fetchAll();
  } else {
    $stmt = $pdo->prepare("
      SELECT p.period_name, p.start_date, p.end_date,
        ps.gross_pay, ps.total_allowances, ps.total_deductions,
        ps.tax_amount, ps.sss_amount, ps.philhealth_amount, ps.net_pay
      FROM payroll_payslips ps
      JOIN payroll_runs r ON r.id = ps.run_id
      JOIN payroll_periods p ON p.id = r.period_id
      WHERE ps.user_id = ?
      ORDER BY p.start_date DESC
    ");
    $stmt->execute([(int)($_SESSION['uid'] ?? 0)]);
    $rows = $stmt->fetchAll();
  }
}

include "_header.php";
?>
<h4 class="mb-3">Payroll - Reports</h4>

<?php if($missing): ?>
  <div class="alert alert-warning">
    Payroll tables are missing: <?= htmlspecialchars(implode(', ', $missing)) ?>.
    Import `pos/install/payroll_schema.sql`.
  </div>
<?php endif; ?>

<?php if(!$is_admin): ?>
  <div class="alert alert-info">You have view-only access.</div>
<?php endif; ?>

<div class="card shadow-sm">
  <div class="card-header"><?= $is_admin ? 'Period Summary' : 'My Payslip Summary' ?></div>
  <div class="table-responsive">
    <table class="table table-sm mb-0">
      <thead>
        <?php if($is_admin): ?>
          <tr>
            <th>Period</th>
            <th>Start</th>
            <th>End</th>
            <th>Slips</th>
            <th>Total Gross</th>
            <th>Total Net</th>
          </tr>
        <?php else: ?>
          <tr>
            <th>Period</th>
            <th>Gross</th>
            <th>Allowances</th>
            <th>Deductions</th>
            <th>Tax</th>
            <th>SSS</th>
            <th>PhilHealth</th>
            <th>Net</th>
          </tr>
        <?php endif; ?>
      </thead>
      <tbody>
        <?php if(!$rows): ?>
          <tr><td colspan="<?= $is_admin ? 6 : 8 ?>" class="text-muted p-3">No payroll data.</td></tr>
        <?php endif; ?>
        <?php foreach($rows as $r): ?>
          <?php if($is_admin): ?>
            <tr>
              <td><?= htmlspecialchars($r['period_name']) ?></td>
              <td><?= htmlspecialchars($r['start_date']) ?></td>
              <td><?= htmlspecialchars($r['end_date']) ?></td>
              <td><?= (int)$r['slip_count'] ?></td>
              <td><?= number_format((float)$r['total_gross'],2) ?></td>
              <td><?= number_format((float)$r['total_net'],2) ?></td>
            </tr>
          <?php else: ?>
            <tr>
              <td><?= htmlspecialchars($r['period_name']) ?></td>
              <td><?= number_format((float)$r['gross_pay'],2) ?></td>
              <td><?= number_format((float)$r['total_allowances'],2) ?></td>
              <td><?= number_format((float)$r['total_deductions'],2) ?></td>
              <td><?= number_format((float)$r['tax_amount'],2) ?></td>
              <td><?= number_format((float)$r['sss_amount'],2) ?></td>
              <td><?= number_format((float)$r['philhealth_amount'],2) ?></td>
              <td class="fw-semibold"><?= number_format((float)$r['net_pay'],2) ?></td>
            </tr>
          <?php endif; ?>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include "_footer.php"; ?>
