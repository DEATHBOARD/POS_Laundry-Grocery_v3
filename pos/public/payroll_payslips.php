<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/payroll.php');
require_login();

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
$err = null;
$ok = null;

function payroll_calc_hourly(float $rate, string $rate_type): float {
  if ($rate_type === 'HOURLY') return $rate;
  if ($rate_type === 'DAILY') return $rate / 8.0;
  return $rate / (22.0 * 8.0);
}

function payroll_safe_amount(?string $val): float {
  return $val !== null ? (float)$val : 0.0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  if (!$is_admin) {
    $err = "View-only access.";
  } elseif ($missing) {
    $err = "Payroll tables are missing.";
  } else {
    $action = $_POST['action'] ?? '';
    if ($action === 'generate') {
      $period_id = (int)($_POST['period_id'] ?? 0);
      $period = $pdo->prepare("SELECT * FROM payroll_periods WHERE id=?");
      $period->execute([$period_id]);
      $period = $period->fetch();
      if (!$period) {
        $err = "Invalid pay period.";
      } else {
        $settings = $pdo->query("SELECT * FROM payroll_settings WHERE id=1")->fetch();
        $tax_rate = payroll_safe_amount($settings['tax_rate'] ?? null);
        $sss_rate = payroll_safe_amount($settings['sss_rate'] ?? null);
        $phil_rate = payroll_safe_amount($settings['philhealth_rate'] ?? null);

        $pdo->beginTransaction();
        try {
          $run_ids = $pdo->prepare("SELECT id FROM payroll_runs WHERE period_id=?");
          $run_ids->execute([$period_id]);
          $run_ids = $run_ids->fetchAll(PDO::FETCH_COLUMN);
          if ($run_ids) {
            $in = implode(',', array_fill(0, count($run_ids), '?'));
            $pdo->prepare("DELETE FROM payroll_payslips WHERE run_id IN ($in)")->execute($run_ids);
            $pdo->prepare("DELETE FROM payroll_runs WHERE id IN ($in)")->execute($run_ids);
          }

          $pdo->prepare("INSERT INTO payroll_runs(period_id,status) VALUES (?, 'DRAFT')")->execute([$period_id]);
          $run_id = (int)$pdo->lastInsertId();

          $employees = $pdo->query("
            SELECT u.id, u.full_name, pr.base_rate, pr.rate_type
            FROM users u
            LEFT JOIN payroll_employee_rates pr ON pr.user_id = u.id
            WHERE u.is_active=1
            ORDER BY u.full_name ASC
          ")->fetchAll();

          $time_stmt = $pdo->prepare("
            SELECT SUM(hours_worked) AS hours_worked, SUM(ot_hours) AS ot_hours
            FROM payroll_time_entries
            WHERE user_id=? AND work_date BETWEEN ? AND ?
          ");
          $allow_stmt = $pdo->prepare("
            SELECT SUM(amount) AS total_all, SUM(CASE WHEN is_taxable=1 THEN amount ELSE 0 END) AS total_taxable
            FROM payroll_allowances
            WHERE user_id=? AND is_active=1
          ");
          $deduct_stmt = $pdo->prepare("
            SELECT SUM(amount) AS total_deduct
            FROM payroll_deductions
            WHERE user_id=? AND is_active=1
          ");
          $insert = $pdo->prepare("
            INSERT INTO payroll_payslips(
              run_id, user_id, gross_pay, total_allowances, total_deductions,
              tax_amount, sss_amount, philhealth_amount, net_pay
            ) VALUES (?,?,?,?,?,?,?,?,?)
          ");

          foreach ($employees as $emp) {
            $user_id = (int)$emp['id'];
            $rate_type = strtoupper((string)($emp['rate_type'] ?? 'MONTHLY'));
            $base_rate = payroll_safe_amount($emp['base_rate'] ?? null);

            $time_stmt->execute([$user_id, $period['start_date'], $period['end_date']]);
            $time = $time_stmt->fetch();
            $hours = payroll_safe_amount($time['hours_worked'] ?? null);
            $ot_hours = payroll_safe_amount($time['ot_hours'] ?? null);

            $hourly = payroll_calc_hourly($base_rate, $rate_type);
            if ($rate_type === 'MONTHLY' && $hours <= 0) {
              $gross = $base_rate;
            } else {
              $gross = ($hours * $hourly) + ($ot_hours * $hourly * 1.25);
            }

            $allow_stmt->execute([$user_id]);
            $allow = $allow_stmt->fetch();
            $total_allow = payroll_safe_amount($allow['total_all'] ?? null);
            $taxable_allow = payroll_safe_amount($allow['total_taxable'] ?? null);

            $deduct_stmt->execute([$user_id]);
            $deduct = $deduct_stmt->fetch();
            $total_deduct = payroll_safe_amount($deduct['total_deduct'] ?? null);

            $tax = ($gross + $taxable_allow) * ($tax_rate / 100.0);
            $sss = $gross * ($sss_rate / 100.0);
            $phil = $gross * ($phil_rate / 100.0);
            $net = $gross + $total_allow - ($total_deduct + $tax + $sss + $phil);

            $insert->execute([
              $run_id,
              $user_id,
              round($gross, 2),
              round($total_allow, 2),
              round($total_deduct, 2),
              round($tax, 2),
              round($sss, 2),
              round($phil, 2),
              round($net, 2),
            ]);
          }

          $pdo->commit();
          $ok = "Payslips generated.";
        } catch (Exception $e) {
          $pdo->rollBack();
          $err = $e->getMessage();
        }
      }
    }
  }
}

$periods = [];
$selected_period = (int)($_GET['period_id'] ?? 0);
if (!$missing) {
  $periods = $pdo->query("SELECT * FROM payroll_periods ORDER BY start_date DESC")->fetchAll();
  if ($selected_period <= 0 && $periods) {
    $selected_period = (int)$periods[0]['id'];
  }
}

$payslips = [];
$selected_period_row = null;
if (!$missing && $selected_period > 0) {
  foreach ($periods as $p) {
    if ((int)$p['id'] === $selected_period) {
      $selected_period_row = $p;
      break;
    }
  }
  $sql = "
    SELECT ps.*, u.full_name, r.period_id
    FROM payroll_payslips ps
    JOIN payroll_runs r ON r.id = ps.run_id
    JOIN users u ON u.id = ps.user_id
    WHERE r.period_id = ?
  ";
  $params = [$selected_period];
  if (!$is_admin) {
    $sql .= " AND ps.user_id = ?";
    $params[] = (int)($_SESSION['uid'] ?? 0);
  }
  $sql .= " ORDER BY u.full_name ASC";
  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  $payslips = $stmt->fetchAll();
}

include "_header.php";
?>
<h4 class="mb-3">Payroll - Payslips</h4>

<?php if($missing): ?>
  <div class="alert alert-warning">
    Payroll tables are missing: <?= htmlspecialchars(implode(', ', $missing)) ?>.
    Import `pos/install/payroll_schema.sql`.
  </div>
<?php endif; ?>
<?php if($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<?php if($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

<div class="card shadow-sm mb-3">
  <div class="card-header">Select Period</div>
  <div class="card-body">
    <form method="get" class="row g-2">
      <div class="col-md-4">
        <select class="form-select" name="period_id">
          <?php foreach($periods as $p): ?>
            <option value="<?= (int)$p['id'] ?>"<?= (int)$p['id'] === $selected_period ? ' selected' : '' ?>>
              <?= htmlspecialchars($p['period_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <button class="btn btn-outline-secondary w-100">View</button>
      </div>
    </form>
  </div>
</div>

<?php if($is_admin): ?>
  <div class="card shadow-sm mb-3">
    <div class="card-header">Generate Payslips</div>
    <div class="card-body">
      <form method="post" class="row g-2">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
        <input type="hidden" name="action" value="generate">
        <div class="col-md-4">
          <label class="form-label">Pay period</label>
          <select class="form-select" name="period_id">
            <?php foreach($periods as $p): ?>
              <option value="<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['period_name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
          <button class="btn btn-primary w-100">Generate</button>
        </div>
      </form>
    </div>
  </div>
<?php else: ?>
  <div class="alert alert-info">You have view-only access.</div>
<?php endif; ?>

<div class="card shadow-sm">
  <div class="card-header">Payslips <?= $selected_period_row ? ' - ' . htmlspecialchars($selected_period_row['period_name']) : '' ?></div>
  <div class="table-responsive">
    <table class="table table-sm mb-0">
      <thead>
        <tr>
          <th>Employee</th>
          <th>Gross</th>
          <th>Allowances</th>
          <th>Deductions</th>
          <th>Tax</th>
          <th>SSS</th>
          <th>PhilHealth</th>
          <th>Net</th>
        </tr>
      </thead>
      <tbody>
        <?php if(!$payslips): ?>
          <tr><td colspan="8" class="text-muted p-3">No payslips found.</td></tr>
        <?php endif; ?>
        <?php foreach($payslips as $ps): ?>
          <tr>
            <td><?= htmlspecialchars($ps['full_name']) ?></td>
            <td><?= number_format((float)$ps['gross_pay'],2) ?></td>
            <td><?= number_format((float)$ps['total_allowances'],2) ?></td>
            <td><?= number_format((float)$ps['total_deductions'],2) ?></td>
            <td><?= number_format((float)$ps['tax_amount'],2) ?></td>
            <td><?= number_format((float)$ps['sss_amount'],2) ?></td>
            <td><?= number_format((float)$ps['philhealth_amount'],2) ?></td>
            <td class="fw-semibold"><?= number_format((float)$ps['net_pay'],2) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include "_footer.php"; ?>
