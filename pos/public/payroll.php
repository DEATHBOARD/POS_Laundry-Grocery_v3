<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/payroll.php');
require_login();

$role = $_SESSION['role'] ?? '';
$is_admin = payroll_is_admin();
$missing = payroll_missing_tables($pdo, [
  'payroll_employee_rates',
  'payroll_periods',
  'payroll_time_entries',
  'payroll_allowances',
  'payroll_deductions',
  'payroll_runs',
  'payroll_payslips',
  'payroll_settings',
]);

include "_header.php";
?>
<h4 class="mb-3">Payroll</h4>

<?php if($missing): ?>
  <div class="alert alert-warning">
    Payroll tables are missing: <?= htmlspecialchars(implode(', ', $missing)) ?>.
    Import `pos/install/payroll_schema.sql` to enable the module.
  </div>
<?php endif; ?>

<?php if(!$is_admin): ?>
  <div class="alert alert-info">You have view-only access.</div>
<?php endif; ?>

<div class="row g-3">
  <div class="col-md-3">
    <a class="card shadow-sm text-decoration-none text-dark" href="payroll_employees.php">
      <div class="card-body">
        <div class="fw-semibold">Employee List</div>
        <div class="text-muted small">Rates and roles</div>
      </div>
    </a>
  </div>
  <div class="col-md-3">
    <a class="card shadow-sm text-decoration-none text-dark" href="payroll_periods.php">
      <div class="card-body">
        <div class="fw-semibold">Pay Periods</div>
        <div class="text-muted small">Create and close periods</div>
      </div>
    </a>
  </div>
  <div class="col-md-3">
    <a class="card shadow-sm text-decoration-none text-dark" href="payroll_attendance.php">
      <div class="card-body">
        <div class="fw-semibold">Time & Attendance</div>
        <div class="text-muted small">Hours and OT logs</div>
      </div>
    </a>
  </div>
  <div class="col-md-3">
    <a class="card shadow-sm text-decoration-none text-dark" href="payroll_allowances.php">
      <div class="card-body">
        <div class="fw-semibold">Allowances</div>
        <div class="text-muted small">Employee add-ons</div>
      </div>
    </a>
  </div>
  <div class="col-md-3">
    <a class="card shadow-sm text-decoration-none text-dark" href="payroll_deductions.php">
      <div class="card-body">
        <div class="fw-semibold">Deductions</div>
        <div class="text-muted small">Loans and other deductions</div>
      </div>
    </a>
  </div>
  <div class="col-md-3">
    <a class="card shadow-sm text-decoration-none text-dark" href="payroll_payslips.php">
      <div class="card-body">
        <div class="fw-semibold">Payslips</div>
        <div class="text-muted small">Generate and view slips</div>
      </div>
    </a>
  </div>
  <div class="col-md-3">
    <a class="card shadow-sm text-decoration-none text-dark" href="payroll_reports.php">
      <div class="card-body">
        <div class="fw-semibold">Reports</div>
        <div class="text-muted small">Period summaries</div>
      </div>
    </a>
  </div>
  <?php if($is_admin): ?>
    <div class="col-md-3">
      <a class="card shadow-sm text-decoration-none text-dark" href="payroll_settings.php">
        <div class="card-body">
          <div class="fw-semibold">Tax/SSS/PhilHealth</div>
          <div class="text-muted small">Default rates</div>
        </div>
      </a>
    </div>
  <?php endif; ?>
</div>

<?php include "_footer.php"; ?>
