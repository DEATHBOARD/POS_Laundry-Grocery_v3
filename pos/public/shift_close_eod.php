<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/audit.php');
require_once(__DIR__ . '/../lib/cash_drawer.php');
ensure_cash_drawer_schema($pdo);

require_login();
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['ok' => false, 'message' => 'Method not allowed']);
  exit;
}

if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}
$csrf = (string)($_POST['csrf'] ?? '');
if (empty($_SESSION['csrf']) || !hash_equals((string)$_SESSION['csrf'], $csrf)) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'message' => 'Bad CSRF token']);
  exit;
}

$uid = (int)($_SESSION['uid'] ?? 0);
if ($uid <= 0) {
  http_response_code(401);
  echo json_encode(['ok' => false, 'message' => 'Not authenticated']);
  exit;
}

try {
  $open_stmt = $pdo->prepare("
    SELECT id, cashier_id, opened_at, opening_cash, notes
    FROM cashier_shifts
    WHERE cashier_id = ? AND closed_at IS NULL
    ORDER BY opened_at DESC
    LIMIT 1
  ");
  $open_stmt->execute([$uid]);
  $open_shift = $open_stmt->fetch();

  if (!$open_shift) {
    echo json_encode([
      'ok' => true,
      'already_closed' => true,
      'message' => 'No open shift to close.',
    ]);
    exit;
  }

  $closed_at = date('Y-m-d H:i:s');
  $drawer = drawer_summary($pdo,$open_shift,$closed_at);
  $total_sales = (float)$drawer['total_sales'];
  $closing_cash = (float)$drawer['expected_cash'];
  $variance = 0.0;

  $combined_notes = trim((string)($open_shift['notes'] ?? ''));
  $auto_note = 'Auto-closed via EOD print at ' . date('Y-m-d H:i:s');
  if ($combined_notes !== '') {
    $combined_notes .= ' | ';
  }
  $combined_notes .= $auto_note;

  $update_stmt = $pdo->prepare("
    UPDATE cashier_shifts
    SET closed_at = ?, closing_cash = ?, total_sales = ?, cash_sales = ?, cash_in_total = ?, cash_out_total = ?, expected_cash = ?, variance = ?, notes = ?
    WHERE id = ?
  ");
  $update_stmt->execute([$closed_at, $closing_cash, $total_sales, $drawer['cash_sales'], $drawer['cash_in'], $drawer['cash_out'], $drawer['expected_cash'], $variance, $combined_notes, (int)$open_shift['id']]);

  $done_stmt = $pdo->prepare("
    SELECT opened_at, closed_at, opening_cash, closing_cash, total_sales
    FROM cashier_shifts
    WHERE id = ?
    LIMIT 1
  ");
  $done_stmt->execute([(int)$open_shift['id']]);
  $closed_shift = $done_stmt->fetch() ?: [];

  audit($pdo, $uid, "SHIFT_CLOSE", "cashier_shifts", (int)$open_shift['id'], "auto_close_eod_print expected=$closing_cash variance=0 no_physical_count");

  echo json_encode([
    'ok' => true,
    'already_closed' => false,
    'shift' => [
      'opened_at' => (string)($closed_shift['opened_at'] ?? ''),
      'closed_at' => (string)($closed_shift['closed_at'] ?? ''),
      'opening_cash' => (float)($closed_shift['opening_cash'] ?? 0),
      'closing_cash' => (float)($closed_shift['closing_cash'] ?? 0),
      'total_sales' => (float)($closed_shift['total_sales'] ?? 0),
    ],
  ]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode([
    'ok' => false,
    'message' => 'Failed to close shift: ' . $e->getMessage(),
  ]);
}

