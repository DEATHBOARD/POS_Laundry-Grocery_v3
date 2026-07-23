<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$app = require __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../lib/audit.php';
$app_name = $app['app_name'];
if (file_exists(__DIR__ . '/../config/db.php')) {
  try {
    if (!isset($pdo)) {
      require_once __DIR__ . '/../config/db.php';
    }
    $stmt = $pdo->prepare("SELECT value FROM app_settings WHERE name='app_name' LIMIT 1");
    $stmt->execute();
    $row = $stmt->fetch();
    if (!empty($row['value'])) {
      $app_name = $row['value'];
    }
  } catch (Throwable $e) {
    // Fall back to config value if settings table or DB isn't available.
  }
}
$active_page = basename($_SERVER['PHP_SELF'] ?? '');
$is_login = $active_page === 'login.php';
$show_nav = !empty($_SESSION['uid']);
$inventory_children = [
  ['href' => 'products.php', 'label' => 'Product List', 'icon' => 'bi-box-seam'],
  ['href' => 'stockin.php', 'label' => 'Stock In', 'icon' => 'bi-box-arrow-in-down'],
  ['href' => 'stock_outs.php', 'label' => 'Stock Out', 'icon' => 'bi-box-arrow-up'],
  ['href' => 'bad_orders.php', 'label' => 'BO / Bad Orders', 'icon' => 'bi-exclamation-octagon'],
  ['href' => 'inventory.php#stock-adjustment', 'label' => 'Stock Adjustment', 'icon' => 'bi-sliders'],
  ['href' => 'inventory.php#physical-inventory', 'label' => 'Physical Inventory', 'icon' => 'bi-clipboard-check'],
  ['href' => 'stock_movements.php', 'label' => 'Stock Movement', 'icon' => 'bi-arrow-left-right'],
  ['href' => 'inventory.php#low-stock', 'label' => 'Low Stock', 'icon' => 'bi-exclamation-triangle'],
  ['href' => 'reports.php', 'label' => 'Expiration Monitoring', 'icon' => 'bi-calendar-x'],
  ['href' => 'purchase_orders.php', 'label' => 'Purchase Orders', 'icon' => 'bi-cart-check'],
  ['href' => 'inventory_summary.php', 'label' => 'Inventory Reports', 'icon' => 'bi-bar-chart-line'],
];
$reports_children = [
  ['href' => 'sales_history.php', 'label' => 'Sales History', 'icon' => 'bi-receipt'],
  ['href' => 'eod_report.php', 'label' => 'EOD Report', 'icon' => 'bi-journal-check'],
];$payroll_children = [
  ['href' => 'payroll.php', 'label' => 'Overview', 'icon' => 'bi-speedometer2'],
  ['href' => 'payroll_employees.php', 'label' => 'Employee List', 'icon' => 'bi-people'],
  ['href' => 'payroll_periods.php', 'label' => 'Pay Periods', 'icon' => 'bi-calendar-range'],
  ['href' => 'payroll_attendance.php', 'label' => 'Time & Attendance', 'icon' => 'bi-clock-history'],
  ['href' => 'payroll_allowances.php', 'label' => 'Allowances', 'icon' => 'bi-plus-circle'],
  ['href' => 'payroll_deductions.php', 'label' => 'Deductions', 'icon' => 'bi-dash-circle'],
  ['href' => 'payroll_payslips.php', 'label' => 'Payslips', 'icon' => 'bi-receipt-cutoff'],
  ['href' => 'payroll_reports.php', 'label' => 'Reports', 'icon' => 'bi-clipboard-data'],
];
$settings_children = [
  ['href' => 'approvals.php', 'label' => 'Approvals', 'icon' => 'bi-check2-circle'],
];
$nav_items = [
  ['href' => 'dashboard.php', 'label' => 'Dashboard', 'icon' => 'bi-grid'],
  ['href' => 'pos_sale.php', 'label' => 'New Sale', 'icon' => 'bi-cart-plus'],
  ['href' => 'wholesale_orders.php', 'label' => 'Wholesale Orders', 'icon' => 'bi-boxes'],
  ['href' => 'inventory.php', 'label' => 'Inventory', 'icon' => 'bi-boxes', 'children' => &$inventory_children],
  ['href' => 'reports.php', 'label' => 'Reports', 'icon' => 'bi-bar-chart-line', 'children' => &$reports_children],
  ['href' => 'payroll.php', 'label' => 'Payroll', 'icon' => 'bi-wallet2', 'children' => &$payroll_children],
  ['href' => 'settings.php', 'label' => 'Settings', 'icon' => 'bi-gear', 'children' => &$settings_children],
];$role = $_SESSION['role'] ?? '';
$nav_items[] = ['href' => 'customers.php', 'label' => 'Customers', 'icon' => 'bi-people'];
$nav_items[] = ['href' => 'suppliers.php', 'label' => 'Suppliers', 'icon' => 'bi-truck'];
$nav_items[] = ['href' => 'credit_accounts.php', 'label' => 'Credit Accounts', 'icon' => 'bi-journal-text'];
$nav_items[] = ['href' => 'banking_system.php', 'label' => 'Banking System', 'icon' => 'bi-bank'];
$nav_items[] = ['href' => 'returns.php', 'label' => 'Returns', 'icon' => 'bi-arrow-counterclockwise'];
$nav_items[] = ['href' => 'shifts.php', 'label' => 'Shifts', 'icon' => 'bi-clock-history'];
$nav_items[] = ['href' => 'cash_movements.php', 'label' => 'Cash In / Out', 'icon' => 'bi-arrow-down-up'];
$settings_children[] = ['href' => 'accounts.php', 'label' => 'Accounts', 'icon' => 'bi-people'];
$settings_children[] = ['href' => 'settings.php', 'label' => 'App Name', 'icon' => 'bi-type'];
$settings_children[] = ['href' => 'categories.php', 'label' => 'Categories', 'icon' => 'bi-tags'];
$payroll_children[] = ['href' => 'payroll_settings.php', 'label' => 'Tax/SSS/PhilHealth', 'icon' => 'bi-percent'];
if ($role === 'admin') {
  $reports_children[] = ['href' => 'supplier_price_history.php', 'label' => 'Supplier Price History', 'icon' => 'bi-clock-history'];
}
$reports_children[] = ['href' => 'expenses.php', 'label' => 'Expenses', 'icon' => 'bi-cash-stack'];
$expiry_popup_items = [];
$expiry_popup_total = 0;
$show_expiry_popup = false;
$open_shift_popup = null;
$logout_open_shift = null;
$logout_eod_summary = null;

if ($show_nav && isset($pdo)) {
  if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['action']) &&
    $_POST['action'] === 'update_opening_cash_popup'
  ) {
    if (function_exists('csrf_check')) {
      csrf_check();
    }
    try {
      $uid_for_shift = (int)($_SESSION['uid'] ?? 0);
      $new_opening_cash = (float)($_POST['opening_cash'] ?? 0);
      if ($new_opening_cash < 0) {
        $new_opening_cash = 0;
      }
      $shift_upd = $pdo->prepare("
        UPDATE cashier_shifts
        SET opening_cash = ?
        WHERE cashier_id = ? AND closed_at IS NULL
        ORDER BY opened_at DESC
        LIMIT 1
      ");
      $shift_upd->execute([$new_opening_cash, $uid_for_shift]);
      if ($shift_upd->rowCount() > 0) {
        audit($pdo, $uid_for_shift, 'SHIFT_OPENING_CASH_UPDATE', 'cashier_shifts', null, 'opening_cash=' . number_format($new_opening_cash, 2, '.', ''));
      }
      if ($shift_upd->rowCount() > 0) {
        $shift_get = $pdo->prepare("
          SELECT opened_at, opening_cash
          FROM cashier_shifts
          WHERE cashier_id = ? AND closed_at IS NULL
          ORDER BY opened_at DESC
          LIMIT 1
        ");
        $shift_get->execute([$uid_for_shift]);
        $shift_row = $shift_get->fetch();
        if ($shift_row) {
          $_SESSION['open_shift_popup'] = [
            'opened_at' => (string)$shift_row['opened_at'],
            'opening_cash' => (float)$shift_row['opening_cash'],
          ];
        }
      }
    } catch (Throwable $e) {
      // Ignore update failures and continue normal page flow.
    }
    header('Location: ' . ($_SERVER['REQUEST_URI'] ?? 'dashboard.php'));
    exit;
  }

  try {
    $expiry_stmt = $pdo->query("
      SELECT
        p.product_name,
        b.batch_no,
        b.expiry_date,
        b.qty_on_hand,
        DATEDIFF(b.expiry_date, CURDATE()) AS days_to_expiry
      FROM inventory_batches b
      JOIN products p ON p.id = b.product_id
      WHERE b.qty_on_hand > 0
        AND b.expiry_date IS NOT NULL
        AND b.expiry_date <= DATE_ADD(CURDATE(), INTERVAL 5 DAY)
      ORDER BY b.expiry_date ASC, p.product_name ASC
      LIMIT 10
    ");
    $expiry_popup_items = $expiry_stmt->fetchAll();

    $expiry_count_stmt = $pdo->query("
      SELECT COUNT(*)
      FROM inventory_batches b
      WHERE b.qty_on_hand > 0
        AND b.expiry_date IS NOT NULL
        AND b.expiry_date <= DATE_ADD(CURDATE(), INTERVAL 5 DAY)
    ");
    $expiry_popup_total = (int)$expiry_count_stmt->fetchColumn();

    $today_key = date('Y-m-d');
    $seen_key = (string)($_SESSION['expiry_popup_seen_date'] ?? '');
    if ($expiry_popup_total > 0 && $seen_key !== $today_key) {
      $show_expiry_popup = true;
      $_SESSION['expiry_popup_seen_date'] = $today_key;
    }
  } catch (Throwable $e) {
    // Ignore popup if schema is not ready.
  }

  // Check if current cashier/admin has an open shift for logout confirmation.
  if (in_array($role, ['admin', 'cashier'], true)) {
    try {
      $shift_stmt = $pdo->prepare("
        SELECT id, opened_at, opening_cash
        FROM cashier_shifts
        WHERE cashier_id = ? AND closed_at IS NULL
        ORDER BY opened_at DESC
        LIMIT 1
      ");
      $shift_stmt->execute([(int)($_SESSION['uid'] ?? 0)]);
      $shift_row = $shift_stmt->fetch();
      if ($shift_row) {
        $logout_open_shift = [
          'id' => (int)$shift_row['id'],
          'opened_at' => (string)$shift_row['opened_at'],
          'opening_cash' => (float)$shift_row['opening_cash'],
        ];
      }
    } catch (Throwable $e) {
      // Ignore missing shift table.
    }
  }

  // Build a lightweight EOD summary for logout modal.
  if (in_array($role, ['admin', 'cashier'], true)) {
    try {
      $day_start = date('Y-m-d') . ' 00:00:00';
      $day_end = date('Y-m-d') . ' 23:59:59';
      $where = "s.sale_datetime BETWEEN ? AND ?";
      $params = [$day_start, $day_end];
      $scope_label = 'All cashiers';
      if ($role === 'cashier') {
        $where .= " AND s.cashier_id = ?";
        $params[] = (int)($_SESSION['uid'] ?? 0);
        $scope_label = 'Your sales';
      }

      $eod_stmt = $pdo->prepare("
        SELECT
          COUNT(*) AS total_txn,
          SUM(CASE WHEN s.status='PAID' THEN 1 ELSE 0 END) AS paid_txn,
          SUM(CASE WHEN s.status='PAID' THEN s.grand_total ELSE 0 END) AS paid_sales,
          SUM(CASE WHEN s.status='PAID' THEN s.cash_amount ELSE 0 END) AS cash_total,
          SUM(CASE WHEN s.status='PAID' AND s.payment_method='CARD' THEN s.grand_total ELSE 0 END) AS card_total,
          SUM(CASE WHEN s.status='PAID' AND s.payment_method NOT IN ('CASH','CARD') THEN s.grand_total ELSE 0 END) AS other_total
        FROM sales s
        WHERE $where
      ");
      $eod_stmt->execute($params);
      $row = $eod_stmt->fetch();
      $category_rows = [];
      $cat_stmt = $pdo->prepare("
        SELECT COALESCE(c.category_name, 'Uncategorized') AS category_name, SUM(si.line_total) AS amount
        FROM sales s
        JOIN sale_items si ON si.sale_id = s.id
        LEFT JOIN products p ON p.id = si.product_id
        LEFT JOIN categories c ON c.id = p.category_id
        WHERE $where
          AND s.status='PAID'
        GROUP BY c.category_name
        ORDER BY amount DESC
      ");
      $cat_stmt->execute($params);
      $category_rows = $cat_stmt->fetchAll();
      if ($row) {
        $cash_total = (float)($row['cash_total'] ?? 0);
        $card_total = (float)($row['card_total'] ?? 0);
        $other_total = (float)($row['other_total'] ?? 0);
        $logout_eod_summary = [
          'scope' => $scope_label,
          'date' => date('Y-m-d'),
          'total_txn' => (int)($row['total_txn'] ?? 0),
          'paid_txn' => (int)($row['paid_txn'] ?? 0),
          'paid_sales' => (float)($row['paid_sales'] ?? 0),
          'cash_total' => $cash_total,
          'card_total' => $card_total,
          'other_total' => $other_total,
          'total_collected' => $cash_total + $card_total + $other_total,
          'difference' => (float)($row['paid_sales'] ?? 0) - ($cash_total + $card_total + $other_total),
          'category_sales' => $category_rows ?: [],
        ];
      }
    } catch (Throwable $e) {
      // Ignore summary if sales table is not ready.
      $logout_eod_summary = null;
    }
  }
}
if ($show_nav && !empty($_SESSION['open_shift_popup']) && is_array($_SESSION['open_shift_popup'])) {
  $open_shift_popup = $_SESSION['open_shift_popup'];
  unset($_SESSION['open_shift_popup']);
}
?>
<?php
$body_class = $is_login ? '' : 'bg-light sidebar-theme-light';
if (!$is_login && $show_nav) {
  $body_class .= ' has-fixed-navbar';
}
$body_style = '';
if ($is_login && !empty($login_bg_style ?? '')) {
  $body_style = $login_bg_style;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($app_name) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="inc/sidebar.css" rel="stylesheet">
  <?php if (!empty($page_styles)) { echo $page_styles; } ?>
  <style>
    :root {
      --table-surface: #ffffff;
      --table-ink: #1b1b1b;
      --table-muted: #6c7077;
      --table-border: #e7e8ec;
      --table-header-from: #f7f9ff;
      --table-header-to: #eef7f2;
      --table-shadow: 0 6px 18px rgba(19, 24, 32, 0.06);
    }
    .table {
      color: var(--table-ink);
      border-collapse: separate;
      border-spacing: 0 8px;
    }
    .table thead th {
      background: linear-gradient(120deg, var(--table-header-from), var(--table-header-to));
      color: #2a2f36;
      font-size: 0.75rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      border-bottom: 0;
      white-space: nowrap;
    }
    .table tbody tr {
      background: var(--table-surface);
      box-shadow: var(--table-shadow);
    }
    .table tbody tr td {
      border-top: 1px solid var(--table-border);
      border-bottom: 1px solid var(--table-border);
      padding: 0.85rem 1rem;
      vertical-align: middle;
    }
    .table tbody tr td:first-child {
      border-left: 1px solid var(--table-border);
      border-top-left-radius: 12px;
      border-bottom-left-radius: 12px;
    }
    .table tbody tr td:last-child {
      border-right: 1px solid var(--table-border);
      border-top-right-radius: 12px;
      border-bottom-right-radius: 12px;
    }
    .table.table-striped > tbody > tr:nth-of-type(odd) > * {
      --bs-table-bg-type: transparent;
    }
    .table.table-striped > tbody > tr:nth-of-type(odd) {
      background: #fbfbfd;
    }
    .table .btn {
      box-shadow: none;
    }
    @media (max-width: 768px) {
      .table {
        border-spacing: 0 10px;
      }
      .table tbody tr td {
        padding: 0.75rem 0.85rem;
      }
    }
  </style>
</head>
<body class="<?= htmlspecialchars($body_class) ?>"<?= $body_style !== '' ? ' style="' . htmlspecialchars($body_style, ENT_QUOTES) . '"' : '' ?>>
<?php if($show_nav): ?>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark navbar-app">
    <div class="container-fluid">
      <button class="btn btn-outline-light d-lg-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#appSidebar" aria-controls="appSidebar">
        Menu
      </button>
      <button class="btn btn-sm btn-outline-light d-none d-lg-inline-flex align-items-center me-2"
              id="sidebarNavbarToggle"
              type="button"
              data-sidebar-toggle="navbar"
              aria-controls="appSidebarCol"
              aria-expanded="true"
              aria-label="Hide navigation">
        <i class="bi bi-layout-sidebar-inset-reverse" aria-hidden="true"></i>
        <span class="ms-2">Navigation</span>
      </button>
      <a class="navbar-brand" href="dashboard.php"><?= htmlspecialchars($app_name) ?></a>
      <div class="d-flex text-white align-items-center">
        <span class="me-3">User: <?= htmlspecialchars($_SESSION['username'] ?? '') ?> (<?= htmlspecialchars($_SESSION['role'] ?? '') ?>)</span>
        <a class="btn btn-sm btn-outline-light" id="logoutBtn" href="logout.php">Logout</a>
      </div>
    </div>
  </nav>
<?php endif; ?>
<?php if($show_nav): ?>
  <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="appSidebar" aria-labelledby="appSidebarLabel">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="appSidebarLabel">Navigation</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="app-sidebar">
          <div class="app-sidebar-head">
            <div class="app-sidebar-title mb-0">Navigation</div>
            <button type="button" class="btn btn-sm btn-outline-light sidebar-inline-toggle" data-bs-dismiss="offcanvas" aria-label="Hide navigation">
              <i class="bi bi-x-lg"></i>
            </button>
          </div>
          <div class="sidebar-nav">
            <?php foreach($nav_items as $item): ?>
            <?php
              $children = $item['children'] ?? [];
              $child_active = false;
              foreach ($children as $child) {
                if (basename((string)parse_url(($child['href'] ?? ''), PHP_URL_PATH)) === $active_page) {
                  $child_active = true;
                  break;
                }
              }
              $is_active = $item['href'] === $active_page || $child_active;
              $collapse_id = 'nav-' . preg_replace('/[^a-z0-9]+/i', '-', strtolower($item['label']));
            ?>
            <?php if (!empty($children)): ?>
              <div class="sidebar-group">
                <div class="sidebar-group-header">
                  <a class="<?= $is_active ? 'sidebar-link active' : 'sidebar-link' ?>" href="<?= htmlspecialchars($item['href']) ?>"<?= $is_active ? ' aria-current="page"' : '' ?>>
                    <i class="bi <?= htmlspecialchars($item['icon']) ?>"></i>
                    <span><?= htmlspecialchars($item['label']) ?></span>
                  </a>
                  <button class="sidebar-toggle<?= $is_active ? ' active' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?= htmlspecialchars($collapse_id) ?>" aria-expanded="<?= $is_active ? 'true' : 'false' ?>" aria-controls="<?= htmlspecialchars($collapse_id) ?>">
                    <i class="bi bi-chevron-down"></i>
                  </button>
                </div>
                <div class="sidebar-subnav collapse<?= $is_active ? ' show' : '' ?>" id="<?= htmlspecialchars($collapse_id) ?>">
                  <?php foreach ($children as $child): ?>
                    <?php $child_is_active = basename((string)parse_url(($child['href'] ?? ''), PHP_URL_PATH)) === $active_page; ?>
                    <a class="<?= $child_is_active ? 'sidebar-sublink active' : 'sidebar-sublink' ?>" href="<?= htmlspecialchars($child['href']) ?>"<?= $child_is_active ? ' aria-current="page"' : '' ?>>
                      <i class="bi <?= htmlspecialchars($child['icon'] ?? 'bi-dot') ?>"></i>
                      <span><?= htmlspecialchars($child['label']) ?></span>
                    </a>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php else: ?>
              <a class="<?= $is_active ? 'sidebar-link active' : 'sidebar-link' ?>" href="<?= htmlspecialchars($item['href']) ?>"<?= $is_active ? ' aria-current="page"' : '' ?>>
                <i class="bi <?= htmlspecialchars($item['icon']) ?>"></i>
                <span><?= htmlspecialchars($item['label']) ?></span>
              </a>
            <?php endif; ?>
            <?php endforeach; ?>
          </div>
          <div class="sidebar-footer-note">Quad-A Solutions the Developer</div>
        </div>
    </div>
  </div>
  <div class="container-fluid py-4">
    <div class="row g-3">
      <div class="col-lg-3 d-none d-lg-block app-sidebar-col" id="appSidebarCol">
        <div class="app-sidebar shadow-sm">
          <div class="app-sidebar-head">
            <div class="app-sidebar-title mb-0">Navigation</div>
          </div>
          <div class="sidebar-nav">
            <?php foreach($nav_items as $item): ?>
              <?php
                $children = $item['children'] ?? [];
                $child_active = false;
                foreach ($children as $child) {
                  if (basename((string)parse_url(($child['href'] ?? ''), PHP_URL_PATH)) === $active_page) {
                    $child_active = true;
                    break;
                  }
                }
                $is_active = $item['href'] === $active_page || $child_active;
                $collapse_id = 'nav-' . preg_replace('/[^a-z0-9]+/i', '-', strtolower($item['label'])) . '-desktop';
              ?>
              <?php if (!empty($children)): ?>
                <div class="sidebar-group">
                  <div class="sidebar-group-header">
                    <a class="<?= $is_active ? 'sidebar-link active' : 'sidebar-link' ?>" href="<?= htmlspecialchars($item['href']) ?>"<?= $is_active ? ' aria-current="page"' : '' ?>>
                      <i class="bi <?= htmlspecialchars($item['icon']) ?>"></i>
                      <span><?= htmlspecialchars($item['label']) ?></span>
                    </a>
                    <button class="sidebar-toggle<?= $is_active ? ' active' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?= htmlspecialchars($collapse_id) ?>" aria-expanded="<?= $is_active ? 'true' : 'false' ?>" aria-controls="<?= htmlspecialchars($collapse_id) ?>">
                      <i class="bi bi-chevron-down"></i>
                    </button>
                  </div>
                  <div class="sidebar-subnav collapse<?= $is_active ? ' show' : '' ?>" id="<?= htmlspecialchars($collapse_id) ?>">
                    <?php foreach ($children as $child): ?>
                      <?php $child_is_active = basename((string)parse_url(($child['href'] ?? ''), PHP_URL_PATH)) === $active_page; ?>
                      <a class="<?= $child_is_active ? 'sidebar-sublink active' : 'sidebar-sublink' ?>" href="<?= htmlspecialchars($child['href']) ?>"<?= $child_is_active ? ' aria-current="page"' : '' ?>>
                        <i class="bi <?= htmlspecialchars($child['icon'] ?? 'bi-dot') ?>"></i>
                        <span><?= htmlspecialchars($child['label']) ?></span>
                      </a>
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php else: ?>
                <a class="<?= $is_active ? 'sidebar-link active' : 'sidebar-link' ?>" href="<?= htmlspecialchars($item['href']) ?>"<?= $is_active ? ' aria-current="page"' : '' ?>>
                  <i class="bi <?= htmlspecialchars($item['icon']) ?>"></i>
                  <span><?= htmlspecialchars($item['label']) ?></span>
                </a>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
          <div class="sidebar-footer-note">Quad-A Solutions the Developer</div>
        </div>
      </div>
      <div class="col-12 col-lg-9 app-main-col" id="appMainCol">
<?php else: ?>
  <div class="container py-4">
<?php endif; ?>
