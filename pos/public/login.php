<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/audit.php');
session_start();

if (!empty($_SESSION['uid'])) { header("Location: dashboard.php"); exit; }

$err = null;
$login_bg_color = '#f5f6fa';
$login_bg_image = '';
$app_name = 'POS';
$developer_logo_url = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $u = trim($_POST['username'] ?? '');
  $p = $_POST['password'] ?? '';

  $stmt = $pdo->prepare("SELECT u.*, r.role_name FROM users u JOIN roles r ON r.id=u.role_id WHERE u.username=? AND u.is_active=1 LIMIT 1");
  $stmt->execute([$u]);
  $row = $stmt->fetch();

  if ($row && !empty($row['password_hash']) && password_verify($p, $row['password_hash'])) {
    $_SESSION['uid'] = (int)$row['id'];
    $_SESSION['username'] = $row['username'];
    $_SESSION['role'] = $row['role_name'];

    // Ensure cashier shift is ready right after login.
    if (in_array($_SESSION['role'], ['admin', 'cashier'], true)) {
      try {
        $shift_stmt = $pdo->prepare("
          SELECT id, opened_at, opening_cash
          FROM cashier_shifts
          WHERE cashier_id = ? AND closed_at IS NULL
          ORDER BY opened_at DESC
          LIMIT 1
        ");
        $shift_stmt->execute([$_SESSION['uid']]);
        $open_shift = $shift_stmt->fetch();
        $auto_opened_shift = false;

        // Auto-open for cashier/admin accounts when no shift is currently open.
        if (!$open_shift) {
          $opening_cash = 0.0;
          $open_note = 'Auto-opened on login';
          $ins = $pdo->prepare("INSERT INTO cashier_shifts(cashier_id, opening_cash, notes) VALUES (?,?,?)");
          $ins->execute([$_SESSION['uid'], $opening_cash, $open_note]);
          $new_shift_id = (int)$pdo->lastInsertId();
          audit($pdo, $_SESSION['uid'], "SHIFT_OPEN", "cashier_shifts", $new_shift_id, "auto_open_login opening_cash=0");
          $auto_opened_shift = true;

          $get = $pdo->prepare("SELECT id, opened_at, opening_cash FROM cashier_shifts WHERE id=? LIMIT 1");
          $get->execute([$new_shift_id]);
          $open_shift = $get->fetch();
        }

        if ($open_shift) {
          $_SESSION['open_shift_popup'] = [
            'opened_at' => (string)$open_shift['opened_at'],
            'opening_cash' => (float)$open_shift['opening_cash'],
            'auto_opened' => $auto_opened_shift,
          ];
        } else {
          unset($_SESSION['open_shift_popup']);
        }
      } catch (Throwable $e) {
        // Ignore if shift table is not available yet.
        unset($_SESSION['open_shift_popup']);
      }
    } else {
      unset($_SESSION['open_shift_popup']);
    }

    $pdo->prepare("UPDATE users SET last_login=NOW() WHERE id=?")->execute([$_SESSION['uid']]);
    audit($pdo, $_SESSION['uid'], "LOGIN", "users", $_SESSION['uid'], "login ok");
    header("Location: dashboard.php"); exit;
  }
  $err = "Invalid login (or passwords not seeded yet). Run /install/seed.php first.";
  if ($row) audit($pdo, (int)$row['id'], "LOGIN_FAIL", "users", (int)$row['id'], "bad password");
}

try {
  $stmt = $pdo->prepare("SELECT name, value FROM app_settings WHERE name IN ('login_bg_color','login_bg_image','app_name')");
  $stmt->execute();
  foreach ($stmt->fetchAll() as $row) {
    if ($row['name'] === 'login_bg_color' && $row['value'] !== '') {
      $login_bg_color = $row['value'];
    }
    if ($row['name'] === 'login_bg_image') {
      $login_bg_image = $row['value'];
    }
    if ($row['name'] === 'app_name' && $row['value'] !== '') {
      $app_name = $row['value'];
    }
  }
} catch (Throwable $e) {
  // Optional setting; ignore failures.
}

$login_bg_color = preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $login_bg_color) ? $login_bg_color : '#f5f6fa';
$login_bg_image = trim((string)$login_bg_image);
$login_bg_image = str_replace(['"', "'", "\\", "(", ")"], '', $login_bg_image);
$login_bg_style = "background-color: $login_bg_color;";
if ($login_bg_image !== '') {
  $login_bg_style .= " background-image: url('$login_bg_image'); background-size: cover; background-position: center; background-attachment: fixed;";
}
$login_bg_css = htmlspecialchars($login_bg_style, ENT_QUOTES);
$logo_candidates = [
  'uploads/quad-a-logo.png',
  'uploads/quad-a-logo.jpg',
  'uploads/quad-a-logo.jpeg',
  'uploads/quad-a-logo.webp',
  'uploads/quad-a-logo.svg',
];
foreach ($logo_candidates as $candidate) {
  if (is_file(__DIR__ . '/' . $candidate)) {
    $developer_logo_url = $candidate;
    break;
  }
}
$page_styles = "
<style>
  body {
    $login_bg_css
  }
  .login-shell {
    position: relative;
    overflow: hidden;
    background: transparent;
  }
  .login-shell::before,
  .login-shell::after {
    content: \"\";
    position: absolute;
    inset: auto;
    width: 520px;
    height: 520px;
    border-radius: 50%;
    filter: blur(0);
    opacity: 0.2;
    background: radial-gradient(circle at 30% 30%, #ffd7a8, transparent 60%);
  }
  .login-shell::before {
    top: -140px;
    left: -140px;
  }
  .login-shell::after {
    bottom: -180px;
    right: -160px;
    background: radial-gradient(circle at 30% 30%, #b7d8ff, transparent 60%);
  }
  .login-card {
    border: 1px solid rgba(21, 23, 26, 0.08);
    border-radius: 18px;
    box-shadow: 0 20px 55px rgba(15, 23, 42, 0.18);
  }
  .login-head {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
  }
  .login-mark {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: linear-gradient(135deg, #0f766e, #14b8a6);
    box-shadow: 0 10px 24px rgba(15, 118, 110, 0.35);
  }
  .login-title {
    margin: 0;
    font-weight: 600;
  }
  .login-subtitle {
    margin: 0;
    color: #6c7077;
    font-size: 0.9rem;
  }
  .login-form .form-control {
    border-radius: 12px;
  }
  .login-form .btn-primary {
    border-radius: 12px;
    padding: 0.65rem 1rem;
    font-weight: 600;
  }
  .login-note {
    background: #f5f7fb;
    border-radius: 12px;
    padding: 0.75rem 0.9rem;
  }
  .login-developer-footer {
    text-align: center;
    margin-top: 14px;
    font-size: 0.9rem;
    color: #10214d;
    font-weight: 600;
    letter-spacing: 0.01em;
  }
  .login-developer-link {
    color: inherit;
    text-decoration: none;
    display: inline-block;
    background: rgba(255, 255, 255, 0.92);
    border: 1px solid rgba(16, 33, 77, 0.18);
    border-radius: 12px;
    padding: 10px 14px;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.16);
  }
  .login-developer-link:hover {
    text-decoration: none;
    opacity: 1;
    transform: translateY(-1px);
  }
  .login-developer-logo {
    display: block;
    width: 140px;
    max-width: 100%;
    height: auto;
    margin: 0 auto 8px;
  }
  .login-developer-cta {
    font-size: 0.78rem;
    color: #0f766e;
    margin-bottom: 2px;
  }
  @media (max-width: 768px) {
    .login-card {
      border-radius: 16px;
    }
  }
</style>
";
include "_header.php";
?>
<div class="row justify-content-center align-items-center min-vh-100 py-4 login-shell">
  <div class="col-md-5">
    <div class="card login-card">
      <div class="card-body">
        <div class="login-head">
          <div class="login-mark" aria-hidden="true"></div>
          <div>
            <div class="text-uppercase small text-muted">Welcome to</div>
            <h4 class="login-title"><?= htmlspecialchars($app_name) ?></h4>
            <p class="login-subtitle">Sign in to continue</p>
          </div>
        </div>
        <?php if($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
        <form method="post" autocomplete="off" class="login-form">
          <div class="mb-2">
            <label class="form-label">Username</label>
            <input class="form-control" name="username" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input class="form-control" type="password" name="password" required>
          </div>
          <button class="btn btn-primary w-100">Sign in</button>
          <div class="login-note text-muted small mt-3">
            First install? Run: <code>/pos/install/seed.php</code>
          </div>
        </form>
      </div>
    </div>
    <div class="login-developer-footer">
      <a
        href="https://www.facebook.com/profile.php?id=61563315166415"
        target="_blank"
        rel="noopener noreferrer"
        class="login-developer-link"
      >
        <img
          src="<?= htmlspecialchars($developer_logo_url !== '' ? $developer_logo_url : 'uploads/quad-a-logo.png') ?>"
          alt="Quad-A Solutions"
          class="login-developer-logo"
          onerror="this.style.display='none';"
        >
        <div class="login-developer-cta">Click here to visit our Facebook page</div>
        <div>Developer: Quad-A Solutions</div>
      </a>
    </div>
  </div>
</div>
<?php include "_footer.php"; ?>
