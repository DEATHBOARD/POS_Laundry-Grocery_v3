<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/audit.php');
require_role(['admin','cashier','pharmacist','inventory']);

$q = trim($_GET['q'] ?? '');
$status = trim($_GET['status'] ?? '');
$cashier_id = (int)($_GET['cashier_id'] ?? 0);
$date_from = trim($_GET['date_from'] ?? '');
$date_to = trim($_GET['date_to'] ?? '');
$role = $_SESSION['role'] ?? '';
$ok = null;
$err = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $action = $_POST['action'] ?? '';
  try {
    if ($action === 'void') {
      if (!in_array($role, ['admin', 'cashier'], true)) {
        throw new Exception('Only admin or cashier can void sales.');
      }
      $sale_id = (int)($_POST['sale_id'] ?? 0);
      if ($sale_id <= 0) {
        throw new Exception('Invalid sale selected.');
      }

      $uid = (int)($_SESSION['uid'] ?? 0);
      $pdo->beginTransaction();

      $sale_stmt = $pdo->prepare("SELECT id, invoice_no, status FROM sales WHERE id=? FOR UPDATE");
      $sale_stmt->execute([$sale_id]);
      $sale = $sale_stmt->fetch();
      if (!$sale) {
        throw new Exception('Sale not found.');
      }
      if (($sale['status'] ?? '') !== 'PAID') {
        throw new Exception('Only PAID sales can be voided.');
      }

      $item_stmt = $pdo->prepare("SELECT product_id, batch_id, qty FROM sale_items WHERE sale_id=?");
      $item_stmt->execute([$sale_id]);
      $items = $item_stmt->fetchAll();

      $restore_batch_stmt = $pdo->prepare("UPDATE inventory_batches SET qty_on_hand = qty_on_hand + ? WHERE id=?");
      $movement_stmt = $pdo->prepare("INSERT INTO stock_movements(product_id,batch_id,movement_type,qty_change,ref_table,ref_id,notes,performed_by)
                                      VALUES (?,?, 'RETURN', ?, 'sales', ?, ?, ?)");
      foreach ($items as $item) {
        $batch_id = isset($item['batch_id']) ? (int)$item['batch_id'] : 0;
        $qty = (float)($item['qty'] ?? 0);
        if ($qty <= 0) {
          continue;
        }

        if ($batch_id > 0) {
          $restore_batch_stmt->execute([$qty, $batch_id]);
        }

        $movement_stmt->execute([
          (int)$item['product_id'],
          $batch_id > 0 ? $batch_id : null,
          $qty,
          $sale_id,
          'VOID invoice=' . ($sale['invoice_no'] ?? ''),
          $uid
        ]);
      }

      $pdo->prepare("UPDATE sales SET status='VOID' WHERE id=?")->execute([$sale_id]);
      audit($pdo, $uid, 'SALE_VOID', 'sales', $sale_id, 'invoice=' . ($sale['invoice_no'] ?? ''));
      $pdo->commit();
      $ok = 'Sale was voided and stock was restored.';
    }
  } catch (Exception $e) {
    if ($pdo->inTransaction()) {
      $pdo->rollBack();
    }
    $err = $e->getMessage();
  }
}

$schema_missing = false;
try {
  $cashiers = $pdo->query("
    SELECT u.id, u.full_name, u.username, r.role_name
    FROM users u
    JOIN roles r ON r.id = u.role_id
    WHERE u.is_active = 1
    ORDER BY u.full_name ASC
  ")->fetchAll();
} catch (PDOException $e) {
  if ((int)($e->errorInfo[1] ?? 0) === 1146) {
    $schema_missing = true;
    $cashiers = [];
  } else {
    throw $e;
  }
}

$params = [];
$where = [];

if ($q !== '') {
  $where[] = "s.invoice_no LIKE ?";
  $params[] = "%$q%";
}
if ($status !== '') {
  $where[] = "s.status = ?";
  $params[] = $status;
}
if ($cashier_id > 0) {
  $where[] = "s.cashier_id = ?";
  $params[] = $cashier_id;
}
if ($date_from !== '' && $date_to !== '') {
  $where[] = "s.sale_datetime BETWEEN ? AND ?";
  $params[] = $date_from . " 00:00:00";
  $params[] = $date_to . " 23:59:59";
} elseif ($date_from !== '') {
  $where[] = "s.sale_datetime >= ?";
  $params[] = $date_from . " 00:00:00";
} elseif ($date_to !== '') {
  $where[] = "s.sale_datetime <= ?";
  $params[] = $date_to . " 23:59:59";
}

$sql = "
  SELECT s.*, u.full_name, u.username
  FROM sales s
  LEFT JOIN users u ON u.id = s.cashier_id
";
if (!empty($where)) {
  $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY s.sale_datetime DESC, s.id DESC LIMIT 200";

$rows = [];
if (!$schema_missing) {
  try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();
  } catch (PDOException $e) {
    if ((int)($e->errorInfo[1] ?? 0) === 1146) {
      $schema_missing = true;
      $rows = [];
    } else {
      throw $e;
    }
  }
}

$total_amount = 0.0;
foreach ($rows as $row) {
  $total_amount += (float)($row['grand_total'] ?? 0);
}

$status_classes = [
  'PAID' => 'sale-status sale-status-paid',
  'OPEN' => 'sale-status sale-status-open',
  'VOID' => 'sale-status sale-status-void',
  'REFUNDED' => 'sale-status sale-status-refunded',
];

$method_classes = [
  'CASH' => 'sale-method sale-method-cash',
  'GCASH' => 'sale-method sale-method-gcash',
  'MAYA' => 'sale-method sale-method-maya',
  'CARD' => 'sale-method sale-method-card',
  'MIXED' => 'sale-method sale-method-mixed',
];

include "_header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Sales History</h4>
  <div class="text-muted small">
    Showing <?= count($rows) ?> sale(s), total <?= number_format($total_amount, 2) ?>
  </div>
</div>
<?php if ($schema_missing): ?>
  <div class="alert alert-warning">Database schema is missing. Please import database/database.sql first.</div>
<?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<?php if ($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

<style>
  .sale-badges {
    display: inline-flex;
    gap: 0.5rem;
    flex-wrap: wrap;
  }
  .sale-status,
  .sale-method {
    display: inline-flex;
    align-items: center;
    border-radius: 999px;
    padding: 0.25rem 0.65rem;
    font-size: 0.75rem;
    font-weight: 600;
    border: 1px solid transparent;
  }
  .sale-status-paid {
    background: #e9f7ef;
    color: #1f7a4b;
    border-color: #c9eed9;
  }
  .sale-status-open {
    background: #fff7e6;
    color: #a06100;
    border-color: #ffe4b8;
  }
  .sale-status-void {
    background: #fceced;
    color: #a83232;
    border-color: #f7c8cc;
  }
  .sale-status-refunded {
    background: #eef1ff;
    color: #2a3ea0;
    border-color: #d6dcff;
  }
  .sale-method-cash {
    background: #f2f4f7;
    color: #4a4f55;
    border-color: #e2e5ea;
  }
  .sale-method-gcash {
    background: #e8f0ff;
    color: #2b4a9b;
    border-color: #c7d8ff;
  }
  .sale-method-maya {
    background: #eefaf3;
    color: #1c7a4c;
    border-color: #c6efd6;
  }
  .sale-method-card {
    background: #fff3e8;
    color: #c25000;
    border-color: #ffd9bd;
  }
  .sale-method-mixed {
    background: #f3f0ff;
    color: #5a3fbf;
    border-color: #e1d6ff;
  }
</style>

<div class="card shadow-sm mb-3">
  <div class="card-body">
    <form class="row g-2 align-items-end" method="get">
      <div class="col-md-3">
        <label class="form-label" for="q">Invoice search</label>
        <input class="form-control" id="q" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Invoice no.">
      </div>
      <div class="col-md-2">
        <label class="form-label" for="status">Status</label>
        <select class="form-select" id="status" name="status">
          <option value="">All</option>
          <?php foreach (['PAID','OPEN','VOID','REFUNDED'] as $s): ?>
            <option value="<?= $s ?>"<?= $status === $s ? ' selected' : '' ?>><?= $s ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label" for="cashier_id">Cashier</label>
        <select class="form-select" id="cashier_id" name="cashier_id">
          <option value="0">All</option>
          <?php foreach ($cashiers as $c): ?>
            <option value="<?= (int)$c['id'] ?>"<?= $cashier_id === (int)$c['id'] ? ' selected' : '' ?>>
              <?= htmlspecialchars($c['full_name']) ?> (<?= htmlspecialchars($c['role_name']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label" for="date_from">From</label>
        <input class="form-control" id="date_from" name="date_from" type="date" value="<?= htmlspecialchars($date_from) ?>">
      </div>
      <div class="col-md-2">
        <label class="form-label" for="date_to">To</label>
        <input class="form-control" id="date_to" name="date_to" type="date" value="<?= htmlspecialchars($date_to) ?>">
      </div>
      <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
      </div>
      <div class="col-md-2">
        <a class="btn btn-outline-secondary w-100" href="sales_history.php">Reset</a>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-sm table-striped mb-0">
      <thead>
        <tr>
          <th>Date</th>
          <th>Invoice</th>
          <th>Cashier</th>
          <th>Status</th>
          <th>Payment</th>
          <th>Reference</th>
          <th class="text-end">Subtotal</th>
          <th class="text-end">Discount</th>
          <th class="text-end">VAT</th>
          <th class="text-end">Grand Total</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rows)): ?>
          <tr>
            <td colspan="11" class="text-center text-muted py-4">No sales found for the selected filters.</td>
          </tr>
        <?php endif; ?>
        <?php foreach($rows as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['sale_datetime']) ?></td>
            <td><?= htmlspecialchars($r['invoice_no']) ?></td>
            <td><?= htmlspecialchars($r['full_name'] ?? $r['username'] ?? '-') ?></td>
            <td>
              <span class="<?= $status_classes[$r['status']] ?? 'sale-status sale-status-open' ?>">
                <?= htmlspecialchars($r['status']) ?>
              </span>
            </td>
            <td>
              <span class="<?= $method_classes[$r['payment_method']] ?? 'sale-method sale-method-cash' ?>">
                <?= htmlspecialchars($r['payment_method']) ?>
              </span>
            </td>
            <td><?= htmlspecialchars($r['payment_ref'] ?? '-') ?></td>
            <td class="text-end"><?= number_format((float)$r['subtotal'], 2) ?></td>
            <td class="text-end"><?= number_format((float)$r['discount_total'], 2) ?></td>
            <td class="text-end"><?= number_format((float)$r['vat_total'], 2) ?></td>
            <td class="text-end fw-semibold"><?= number_format((float)$r['grand_total'], 2) ?></td>
            <td class="text-nowrap">
              <a class="btn btn-sm btn-outline-secondary" target="_blank" rel="noopener noreferrer" href="print_receipt.php?invoice=<?= urlencode((string)$r['invoice_no']) ?>&thermal=1">Receipt</a>
              <?php if (in_array($role, ['admin','cashier'], true) && ($r['status'] ?? '') === 'PAID'): ?>
                <form method="post" class="d-inline" onsubmit="return confirm('Void this sale and restore stock?');">
                  <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
                  <input type="hidden" name="action" value="void">
                  <input type="hidden" name="sale_id" value="<?= (int)$r['id'] ?>">
                  <button class="btn btn-sm btn-outline-danger">Void</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include "_footer.php"; ?>
