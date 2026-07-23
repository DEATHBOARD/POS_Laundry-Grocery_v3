<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/audit.php');
require_role(['admin','inventory']);

$err = null;
$ok = null;

$pdo->exec("
  CREATE TABLE IF NOT EXISTS expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    expense_date DATE NOT NULL,
    category VARCHAR(100) NOT NULL,
    description VARCHAR(200) NOT NULL,
    amount DECIMAL(12,2) NOT NULL DEFAULT 0,
    payment_method VARCHAR(50) NOT NULL DEFAULT 'Cash',
    reference_no VARCHAR(80) NULL,
    notes TEXT NULL,
    created_by INT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$methods = ['Cash', 'Bank', 'Card', 'Online', 'Other'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  try {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
      $expense_date = $_POST['expense_date'] ?? '';
      $category = trim($_POST['category'] ?? '');
      $description = trim($_POST['description'] ?? '');
      $amount = (float)($_POST['amount'] ?? 0);
      $payment_method = $_POST['payment_method'] ?? 'Cash';
      $reference_no = trim($_POST['reference_no'] ?? '');
      $notes = trim($_POST['notes'] ?? '');
      if ($expense_date === '' || $category === '' || $description === '') {
        throw new Exception("Date, category, and description are required.");
      }
      if (!in_array($payment_method, $methods, true)) {
        throw new Exception("Invalid payment method.");
      }
      $stmt = $pdo->prepare("
        INSERT INTO expenses (expense_date, category, description, amount, payment_method, reference_no, notes, created_by)
        VALUES (?,?,?,?,?,?,?,?)
      ");
      $stmt->execute([
        $expense_date, $category, $description, $amount, $payment_method,
        $reference_no !== '' ? $reference_no : null,
        $notes !== '' ? $notes : null,
        $_SESSION['uid'] ?? null
      ]);
      $eid = (int)$pdo->lastInsertId();
      audit($pdo, $_SESSION['uid'] ?? null, "CREATE_EXPENSE", "expenses", $eid, $category);
      $ok = "Expense added.";
    }

    if ($action === 'edit') {
      $id = (int)($_POST['id'] ?? 0);
      $expense_date = $_POST['expense_date'] ?? '';
      $category = trim($_POST['category'] ?? '');
      $description = trim($_POST['description'] ?? '');
      $amount = (float)($_POST['amount'] ?? 0);
      $payment_method = $_POST['payment_method'] ?? 'Cash';
      $reference_no = trim($_POST['reference_no'] ?? '');
      $notes = trim($_POST['notes'] ?? '');
      if ($id <= 0 || $expense_date === '' || $category === '' || $description === '') {
        throw new Exception("Date, category, and description are required.");
      }
      if (!in_array($payment_method, $methods, true)) {
        throw new Exception("Invalid payment method.");
      }
      $stmt = $pdo->prepare("
        UPDATE expenses
        SET expense_date=?, category=?, description=?, amount=?, payment_method=?, reference_no=?, notes=?
        WHERE id=?
      ");
      $stmt->execute([
        $expense_date, $category, $description, $amount, $payment_method,
        $reference_no !== '' ? $reference_no : null,
        $notes !== '' ? $notes : null,
        $id
      ]);
      audit($pdo, $_SESSION['uid'] ?? null, "UPDATE_EXPENSE", "expenses", $id, $category);
      $ok = "Expense updated.";
    }

    if ($action === 'delete') {
      $id = (int)($_POST['id'] ?? 0);
      if ($id <= 0) {
        throw new Exception("Invalid expense.");
      }
      $stmt = $pdo->prepare("DELETE FROM expenses WHERE id=?");
      $stmt->execute([$id]);
      audit($pdo, $_SESSION['uid'] ?? null, "DELETE_EXPENSE", "expenses", $id, "delete");
      $ok = "Expense deleted.";
    }
  } catch (Exception $e) {
    $err = $e->getMessage();
  }
}

$q = trim($_GET['q'] ?? '');
$params = [];
$sql = "SELECT * FROM expenses";
if ($q !== '') {
  $sql .= " WHERE category LIKE ? OR description LIKE ? OR payment_method LIKE ? OR reference_no LIKE ?";
  $params[] = "%$q%";
  $params[] = "%$q%";
  $params[] = "%$q%";
  $params[] = "%$q%";
}
$sql .= " ORDER BY expense_date DESC, id DESC LIMIT 200";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

include "_header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Expenses</h4>
  <form class="d-flex" method="get">
    <input class="form-control me-2" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search category / description / reference">
    <button class="btn btn-outline-primary">Search</button>
  </form>
</div>

<?php if($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<?php if($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

<?php
$method_classes = [
  'Cash' => 'expense-method expense-method-cash',
  'Bank' => 'expense-method expense-method-bank',
  'Card' => 'expense-method expense-method-card',
  'Online' => 'expense-method expense-method-online',
  'Other' => 'expense-method expense-method-other',
];
?>

<style>
  .expense-method {
    display: inline-flex;
    align-items: center;
    border-radius: 999px;
    padding: 0.25rem 0.65rem;
    font-size: 0.75rem;
    font-weight: 600;
    border: 1px solid transparent;
  }
  .expense-method-cash {
    background: #f2f4f7;
    color: #4a4f55;
    border-color: #e2e5ea;
  }
  .expense-method-bank {
    background: #e8f0ff;
    color: #2b4a9b;
    border-color: #c7d8ff;
  }
  .expense-method-card {
    background: #fff3e8;
    color: #c25000;
    border-color: #ffd9bd;
  }
  .expense-method-online {
    background: #e9f7ef;
    color: #1f7a4b;
    border-color: #c9eed9;
  }
  .expense-method-other {
    background: #f3f0ff;
    color: #5a3fbf;
    border-color: #e1d6ff;
  }
  .expense-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    align-items: center;
  }
</style>

<div class="card shadow-sm mb-4">
  <div class="card-header">Add Expense</div>
  <div class="card-body">
    <form method="post" class="row g-2">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
      <input type="hidden" name="action" value="add">
      <div class="col-md-2">
        <label class="form-label" for="expense_date">Date</label>
        <input class="form-control" id="expense_date" name="expense_date" type="date" required>
      </div>
      <div class="col-md-3">
        <label class="form-label" for="category">Category</label>
        <input class="form-control" id="category" name="category" placeholder="Utilities, Supplies" required>
      </div>
      <div class="col-md-4">
        <label class="form-label" for="description">Description</label>
        <input class="form-control" id="description" name="description" placeholder="Expense description" required>
      </div>
      <div class="col-md-2">
        <label class="form-label" for="amount">Amount</label>
        <input class="form-control" id="amount" name="amount" type="number" step="0.01" value="0">
      </div>
      <div class="col-md-2">
        <label class="form-label" for="payment_method">Payment method</label>
        <select class="form-select" id="payment_method" name="payment_method">
          <?php foreach ($methods as $m): ?>
            <option value="<?= htmlspecialchars($m) ?>"><?= htmlspecialchars($m) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label" for="reference_no">Reference (optional)</label>
        <input class="form-control" id="reference_no" name="reference_no" placeholder="Receipt / ref no.">
      </div>
      <div class="col-md-9">
        <label class="form-label" for="notes">Notes (optional)</label>
        <input class="form-control" id="notes" name="notes" placeholder="Notes">
      </div>
      <div class="col-md-4">
        <button class="btn btn-primary">Create</button>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-header">Expense List</div>
  <div class="table-responsive">
    <table class="table table-sm table-striped mb-0">
      <thead>
        <tr>
          <th>Date</th>
          <th>Category</th>
          <th>Description</th>
          <th>Amount</th>
          <th>Method</th>
          <th>Reference</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($rows as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['expense_date']) ?></td>
            <td><?= htmlspecialchars($r['category']) ?></td>
            <td><?= htmlspecialchars($r['description']) ?></td>
            <td><?= number_format((float)$r['amount'],2) ?></td>
            <td>
              <span class="<?= $method_classes[$r['payment_method']] ?? 'expense-method expense-method-cash' ?>">
                <?= htmlspecialchars($r['payment_method']) ?>
              </span>
            </td>
            <td><?= htmlspecialchars($r['reference_no'] ?? '-') ?></td>
            <td>
              <div class="expense-actions">
                <button
                  type="button"
                  class="btn btn-sm btn-outline-primary"
                  data-bs-toggle="modal"
                  data-bs-target="#editExpenseModal"
                  data-id="<?= (int)$r['id'] ?>"
                  data-expense_date="<?= htmlspecialchars($r['expense_date'], ENT_QUOTES) ?>"
                  data-category="<?= htmlspecialchars($r['category'], ENT_QUOTES) ?>"
                  data-description="<?= htmlspecialchars($r['description'], ENT_QUOTES) ?>"
                  data-amount="<?= htmlspecialchars((string)$r['amount'], ENT_QUOTES) ?>"
                  data-payment_method="<?= htmlspecialchars($r['payment_method'], ENT_QUOTES) ?>"
                  data-reference_no="<?= htmlspecialchars($r['reference_no'] ?? '', ENT_QUOTES) ?>"
                  data-notes="<?= htmlspecialchars($r['notes'] ?? '', ENT_QUOTES) ?>"
                >Edit</button>
                <button
                  type="button"
                  class="btn btn-sm btn-outline-danger"
                  data-bs-toggle="modal"
                  data-bs-target="#deleteExpenseModal"
                  data-id="<?= (int)$r['id'] ?>"
                  data-category="<?= htmlspecialchars($r['category'], ENT_QUOTES) ?>"
                  data-expense_date="<?= htmlspecialchars($r['expense_date'], ENT_QUOTES) ?>"
                >Delete</button>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="editExpenseModal" tabindex="-1" aria-labelledby="editExpenseModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="editExpenseModalLabel">Edit Expense</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
          <input type="hidden" name="action" value="edit">
          <input type="hidden" name="id" id="edit_expense_id">
          <div class="row g-2">
            <div class="col-md-3">
              <label class="form-label" for="edit_expense_date">Date</label>
              <input class="form-control" id="edit_expense_date" name="expense_date" type="date" required>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="edit_category">Category</label>
              <input class="form-control" id="edit_category" name="category" required>
            </div>
            <div class="col-md-5">
              <label class="form-label" for="edit_description">Description</label>
              <input class="form-control" id="edit_description" name="description" required>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="edit_amount">Amount</label>
              <input class="form-control" id="edit_amount" name="amount" type="number" step="0.01">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="edit_payment_method">Payment method</label>
              <select class="form-select" id="edit_payment_method" name="payment_method">
                <?php foreach ($methods as $m): ?>
                  <option value="<?= htmlspecialchars($m) ?>"><?= htmlspecialchars($m) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="edit_reference_no">Reference</label>
              <input class="form-control" id="edit_reference_no" name="reference_no">
            </div>
            <div class="col-md-12">
              <label class="form-label" for="edit_notes">Notes</label>
              <input class="form-control" id="edit_notes" name="notes">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="deleteExpenseModal" tabindex="-1" aria-labelledby="deleteExpenseModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="deleteExpenseModalLabel">Delete Expense</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" id="delete_expense_id">
          <p class="mb-0">Delete expense <strong id="delete_expense_category"></strong> on <strong id="delete_expense_date"></strong>?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button class="btn btn-danger">Delete</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  (function () {
    var editModal = document.getElementById('editExpenseModal');
    if (editModal) {
      editModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        if (!button) return;
        document.getElementById('edit_expense_id').value = button.getAttribute('data-id') || '';
        document.getElementById('edit_expense_date').value = button.getAttribute('data-expense_date') || '';
        document.getElementById('edit_category').value = button.getAttribute('data-category') || '';
        document.getElementById('edit_description').value = button.getAttribute('data-description') || '';
        document.getElementById('edit_amount').value = button.getAttribute('data-amount') || '0';
        document.getElementById('edit_payment_method').value = button.getAttribute('data-payment_method') || 'Cash';
        document.getElementById('edit_reference_no').value = button.getAttribute('data-reference_no') || '';
        document.getElementById('edit_notes').value = button.getAttribute('data-notes') || '';
      });
    }

    var deleteModal = document.getElementById('deleteExpenseModal');
    if (deleteModal) {
      deleteModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        if (!button) return;
        document.getElementById('delete_expense_id').value = button.getAttribute('data-id') || '';
        document.getElementById('delete_expense_category').textContent = button.getAttribute('data-category') || 'this expense';
        document.getElementById('delete_expense_date').textContent = button.getAttribute('data-expense_date') || 'this date';
      });
    }
  })();
</script>

<?php include "_footer.php"; ?>
