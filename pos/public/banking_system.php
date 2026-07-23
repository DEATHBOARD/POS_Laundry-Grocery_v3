<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../config/app.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/audit.php');
require_role(['admin','inventory']);

$err = null;
$ok = null;

$pdo->exec("
  CREATE TABLE IF NOT EXISTS banking_transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trans_date DATE NOT NULL,
    account_name VARCHAR(120) NOT NULL,
    trans_type VARCHAR(20) NOT NULL,
    amount DECIMAL(12,2) NOT NULL DEFAULT 0,
    reference_no VARCHAR(80) NULL,
    notes TEXT NULL,
    created_by INT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$types = ['Deposit', 'Withdrawal', 'Transfer'];
$payment_qr_base_url = trim((string)($app['payment_qr_base_url'] ?? ''));
$qr_image_base_url = trim((string)($app['qr_image_base_url'] ?? ''));

function build_payment_url(string $account, string $base_url): string {
  $account = trim($account);
  if ($account === '') {
    return '';
  }
  if (preg_match('#^https?://#i', $account)) {
    return $account;
  }
  if ($base_url === '') {
    return '';
  }
  return $base_url . rawurlencode($account);
}

function build_qr_image_url(string $payment_url, string $qr_base_url): string {
  if ($payment_url === '' || $qr_base_url === '') {
    return '';
  }
  return $qr_base_url . rawurlencode($payment_url);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  try {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
      $trans_date = $_POST['trans_date'] ?? '';
      $account_name = trim($_POST['account_name'] ?? '');
      $trans_type = $_POST['trans_type'] ?? 'Deposit';
      $amount = (float)($_POST['amount'] ?? 0);
      $reference_no = trim($_POST['reference_no'] ?? '');
      $notes = trim($_POST['notes'] ?? '');
      if ($trans_date === '' || $account_name === '') {
        throw new Exception("Date and account name are required.");
      }
      if (!in_array($trans_type, $types, true)) {
        throw new Exception("Invalid transaction type.");
      }
      $stmt = $pdo->prepare("
        INSERT INTO banking_transactions (trans_date, account_name, trans_type, amount, reference_no, notes, created_by)
        VALUES (?,?,?,?,?,?,?)
      ");
      $stmt->execute([
        $trans_date,
        $account_name,
        $trans_type,
        $amount,
        $reference_no !== '' ? $reference_no : null,
        $notes !== '' ? $notes : null,
        $_SESSION['uid'] ?? null
      ]);
      $bid = (int)$pdo->lastInsertId();
      audit($pdo, $_SESSION['uid'] ?? null, "CREATE_BANKING_TX", "banking_transactions", $bid, $account_name);
      $ok = "Banking transaction added.";
    }

    if ($action === 'edit') {
      $id = (int)($_POST['id'] ?? 0);
      $trans_date = $_POST['trans_date'] ?? '';
      $account_name = trim($_POST['account_name'] ?? '');
      $trans_type = $_POST['trans_type'] ?? 'Deposit';
      $amount = (float)($_POST['amount'] ?? 0);
      $reference_no = trim($_POST['reference_no'] ?? '');
      $notes = trim($_POST['notes'] ?? '');
      if ($id <= 0 || $trans_date === '' || $account_name === '') {
        throw new Exception("Date and account name are required.");
      }
      if (!in_array($trans_type, $types, true)) {
        throw new Exception("Invalid transaction type.");
      }
      $stmt = $pdo->prepare("
        UPDATE banking_transactions
        SET trans_date=?, account_name=?, trans_type=?, amount=?, reference_no=?, notes=?
        WHERE id=?
      ");
      $stmt->execute([
        $trans_date,
        $account_name,
        $trans_type,
        $amount,
        $reference_no !== '' ? $reference_no : null,
        $notes !== '' ? $notes : null,
        $id
      ]);
      audit($pdo, $_SESSION['uid'] ?? null, "UPDATE_BANKING_TX", "banking_transactions", $id, $account_name);
      $ok = "Banking transaction updated.";
    }

    if ($action === 'delete') {
      $id = (int)($_POST['id'] ?? 0);
      if ($id <= 0) {
        throw new Exception("Invalid transaction.");
      }
      $stmt = $pdo->prepare("DELETE FROM banking_transactions WHERE id=?");
      $stmt->execute([$id]);
      audit($pdo, $_SESSION['uid'] ?? null, "DELETE_BANKING_TX", "banking_transactions", $id, "delete");
      $ok = "Banking transaction deleted.";
    }
  } catch (Exception $e) {
    $err = $e->getMessage();
  }
}

$q = trim($_GET['q'] ?? '');
$params = [];
$sql = "SELECT * FROM banking_transactions";
if ($q !== '') {
  $sql .= " WHERE account_name LIKE ? OR trans_type LIKE ? OR reference_no LIKE ?";
  $params[] = "%$q%";
  $params[] = "%$q%";
  $params[] = "%$q%";
}
$sql .= " ORDER BY trans_date DESC, id DESC LIMIT 200";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

include "_header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Banking System</h4>
  <form class="d-flex" method="get">
    <input class="form-control me-2" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search account / type / reference">
    <button class="btn btn-outline-primary">Search</button>
  </form>
</div>

<?php if($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<?php if($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

<?php
$type_classes = [
  'Deposit' => 'bank-type bank-type-deposit',
  'Withdrawal' => 'bank-type bank-type-withdrawal',
  'Transfer' => 'bank-type bank-type-transfer',
];
?>

<style>
  .bank-type {
    display: inline-flex;
    align-items: center;
    border-radius: 999px;
    padding: 0.25rem 0.65rem;
    font-size: 0.75rem;
    font-weight: 600;
    border: 1px solid transparent;
  }
  .bank-type-deposit {
    background: #e9f7ef;
    color: #1f7a4b;
    border-color: #c9eed9;
  }
  .bank-type-withdrawal {
    background: #fff3e8;
    color: #c25000;
    border-color: #ffd9bd;
  }
  .bank-type-transfer {
    background: #e8f0ff;
    color: #2b4a9b;
    border-color: #c7d8ff;
  }
  .bank-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    align-items: center;
  }
  .qr-thumb {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    border: 1px solid #e2e5ea;
    background: #fff;
  }
  .qr-preview {
    border: 1px dashed #d3d7dd;
    border-radius: 12px;
    padding: 0.75rem;
    background: #fbfcfe;
    min-height: 120px;
    display: flex;
    align-items: center;
    gap: 0.75rem;
  }
  .qr-preview img {
    width: 96px;
    height: 96px;
    border-radius: 12px;
    border: 1px solid #e2e5ea;
    background: #fff;
  }
  .qr-preview .qr-meta {
    font-size: 0.8rem;
    color: #566070;
    word-break: break-all;
  }
</style>

<div class="card shadow-sm mb-4">
  <div class="card-header">Add Transaction</div>
  <div class="card-body">
    <form method="post" class="row g-2">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
      <input type="hidden" name="action" value="add">
      <div class="col-md-2">
        <label class="form-label" for="trans_date">Date</label>
        <input class="form-control" id="trans_date" name="trans_date" type="date" required>
      </div>
      <div class="col-md-4">
        <label class="form-label" for="account_name">Account name</label>
        <input class="form-control" id="account_name" name="account_name" placeholder="Bank account" required>
        <div class="form-text">Use full payment URL or account number (uses payment_qr_base_url).</div>
      </div>
      <div class="col-md-2">
        <label class="form-label" for="trans_type">Type</label>
        <select class="form-select" id="trans_type" name="trans_type">
          <?php foreach ($types as $t): ?>
            <option value="<?= htmlspecialchars($t) ?>"><?= htmlspecialchars($t) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label" for="amount">Amount</label>
        <input class="form-control" id="amount" name="amount" type="number" step="0.01" value="0">
      </div>
      <div class="col-md-3">
        <label class="form-label" for="reference_no">Reference (optional)</label>
        <input class="form-control" id="reference_no" name="reference_no" placeholder="Ref no.">
      </div>
      <div class="col-md-9">
        <label class="form-label" for="notes">Notes (optional)</label>
        <input class="form-control" id="notes" name="notes" placeholder="Notes">
      </div>
      <div class="col-md-4">
        <button class="btn btn-primary">Create</button>
      </div>
      <div class="col-12">
        <div class="qr-preview d-none" id="qr_preview_add">
          <img src="" alt="Payment QR" id="qr_preview_add_img">
          <div class="qr-meta">
            <div class="fw-semibold">Payment URL</div>
            <a href="#" target="_blank" rel="noopener" id="qr_preview_add_link"></a>
          </div>
        </div>
        <?php if ($payment_qr_base_url === ''): ?>
          <div class="text-muted small mt-2">
            Set <code>payment_qr_base_url</code> in <code>pos/config/app.php</code> to enable QR for account numbers.
          </div>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-header">Transaction List</div>
  <div class="table-responsive">
    <table class="table table-sm table-striped mb-0">
      <thead>
        <tr>
          <th>Date</th>
          <th>Account</th>
          <th>Type</th>
          <th>QR</th>
          <th>Amount</th>
          <th>Reference</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($rows as $r): ?>
          <?php
            $payment_url = build_payment_url((string)$r['account_name'], $payment_qr_base_url);
            $qr_img_url = build_qr_image_url($payment_url, $qr_image_base_url);
          ?>
          <tr>
            <td><?= htmlspecialchars($r['trans_date']) ?></td>
            <td><?= htmlspecialchars($r['account_name']) ?></td>
            <td>
              <span class="<?= $type_classes[$r['trans_type']] ?? 'bank-type bank-type-deposit' ?>">
                <?= htmlspecialchars($r['trans_type']) ?>
              </span>
            </td>
            <td>
              <?php if ($qr_img_url !== ''): ?>
                <a href="<?= htmlspecialchars($payment_url) ?>" target="_blank" rel="noopener">
                  <img class="qr-thumb" src="<?= htmlspecialchars($qr_img_url) ?>" alt="Payment QR">
                </a>
              <?php else: ?>
                <span class="text-muted small">-</span>
              <?php endif; ?>
            </td>
            <td><?= number_format((float)$r['amount'],2) ?></td>
            <td><?= htmlspecialchars($r['reference_no'] ?? '-') ?></td>
            <td>
              <div class="bank-actions">
                <button
                  type="button"
                  class="btn btn-sm btn-outline-primary"
                  data-bs-toggle="modal"
                  data-bs-target="#editBankModal"
                  data-id="<?= (int)$r['id'] ?>"
                  data-trans_date="<?= htmlspecialchars($r['trans_date'], ENT_QUOTES) ?>"
                  data-account_name="<?= htmlspecialchars($r['account_name'], ENT_QUOTES) ?>"
                  data-trans_type="<?= htmlspecialchars($r['trans_type'], ENT_QUOTES) ?>"
                  data-amount="<?= htmlspecialchars((string)$r['amount'], ENT_QUOTES) ?>"
                  data-reference_no="<?= htmlspecialchars($r['reference_no'] ?? '', ENT_QUOTES) ?>"
                  data-notes="<?= htmlspecialchars($r['notes'] ?? '', ENT_QUOTES) ?>"
                >Edit</button>
                <button
                  type="button"
                  class="btn btn-sm btn-outline-danger"
                  data-bs-toggle="modal"
                  data-bs-target="#deleteBankModal"
                  data-id="<?= (int)$r['id'] ?>"
                  data-account_name="<?= htmlspecialchars($r['account_name'], ENT_QUOTES) ?>"
                  data-trans_date="<?= htmlspecialchars($r['trans_date'], ENT_QUOTES) ?>"
                >Delete</button>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="editBankModal" tabindex="-1" aria-labelledby="editBankModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="editBankModalLabel">Edit Transaction</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
          <input type="hidden" name="action" value="edit">
          <input type="hidden" name="id" id="edit_bank_id">
          <div class="row g-2">
            <div class="col-md-3">
              <label class="form-label" for="edit_trans_date">Date</label>
              <input class="form-control" id="edit_trans_date" name="trans_date" type="date" required>
            </div>
            <div class="col-md-5">
              <label class="form-label" for="edit_account_name">Account name</label>
              <input class="form-control" id="edit_account_name" name="account_name" required>
              <div class="form-text">Use full payment URL or account number (uses payment_qr_base_url).</div>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="edit_trans_type">Type</label>
              <select class="form-select" id="edit_trans_type" name="trans_type">
                <?php foreach ($types as $t): ?>
                  <option value="<?= htmlspecialchars($t) ?>"><?= htmlspecialchars($t) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="edit_amount">Amount</label>
              <input class="form-control" id="edit_amount" name="amount" type="number" step="0.01">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="edit_reference_no">Reference</label>
              <input class="form-control" id="edit_reference_no" name="reference_no">
            </div>
            <div class="col-md-12">
              <label class="form-label" for="edit_notes">Notes</label>
              <input class="form-control" id="edit_notes" name="notes">
            </div>
            <div class="col-12">
              <div class="qr-preview d-none" id="qr_preview_edit">
                <img src="" alt="Payment QR" id="qr_preview_edit_img">
                <div class="qr-meta">
                  <div class="fw-semibold">Payment URL</div>
                  <a href="#" target="_blank" rel="noopener" id="qr_preview_edit_link"></a>
                </div>
              </div>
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

<div class="modal fade" id="deleteBankModal" tabindex="-1" aria-labelledby="deleteBankModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="deleteBankModalLabel">Delete Transaction</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" id="delete_bank_id">
          <p class="mb-0">Delete transaction for <strong id="delete_bank_account"></strong> on <strong id="delete_bank_date"></strong>?</p>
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
    var paymentBase = <?= json_encode($payment_qr_base_url) ?>;
    var qrImageBase = <?= json_encode($qr_image_base_url) ?>;
    var buildPaymentUrl = function (account) {
      if (!account) return '';
      if (/^https?:\/\//i.test(account)) return account;
      if (!paymentBase) return '';
      return paymentBase + encodeURIComponent(account);
    };
    var buildQrUrl = function (paymentUrl) {
      if (!paymentUrl || !qrImageBase) return '';
      return qrImageBase + encodeURIComponent(paymentUrl);
    };
    var updatePreview = function (input, wrapperId, imgId, linkId) {
      var wrapper = document.getElementById(wrapperId);
      var img = document.getElementById(imgId);
      var link = document.getElementById(linkId);
      if (!input || !wrapper || !img || !link) return;
      var paymentUrl = buildPaymentUrl((input.value || '').trim());
      var qrUrl = buildQrUrl(paymentUrl);
      if (!paymentUrl || !qrUrl) {
        wrapper.classList.add('d-none');
        img.removeAttribute('src');
        link.textContent = '';
        link.setAttribute('href', '#');
        return;
      }
      wrapper.classList.remove('d-none');
      img.setAttribute('src', qrUrl);
      link.textContent = paymentUrl;
      link.setAttribute('href', paymentUrl);
    };

    var addAccountInput = document.getElementById('account_name');
    if (addAccountInput) {
      addAccountInput.addEventListener('input', function () {
        updatePreview(addAccountInput, 'qr_preview_add', 'qr_preview_add_img', 'qr_preview_add_link');
      });
      updatePreview(addAccountInput, 'qr_preview_add', 'qr_preview_add_img', 'qr_preview_add_link');
    }

    var editModal = document.getElementById('editBankModal');
    if (editModal) {
      editModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        if (!button) return;
        document.getElementById('edit_bank_id').value = button.getAttribute('data-id') || '';
        document.getElementById('edit_trans_date').value = button.getAttribute('data-trans_date') || '';
        var editAccountInput = document.getElementById('edit_account_name');
        if (editAccountInput) {
          editAccountInput.value = button.getAttribute('data-account_name') || '';
        }
        document.getElementById('edit_trans_type').value = button.getAttribute('data-trans_type') || 'Deposit';
        document.getElementById('edit_amount').value = button.getAttribute('data-amount') || '0';
        document.getElementById('edit_reference_no').value = button.getAttribute('data-reference_no') || '';
        document.getElementById('edit_notes').value = button.getAttribute('data-notes') || '';
        updatePreview(editAccountInput, 'qr_preview_edit', 'qr_preview_edit_img', 'qr_preview_edit_link');
      });
      editModal.addEventListener('input', function (event) {
        if (!event.target || event.target.id !== 'edit_account_name') return;
        updatePreview(event.target, 'qr_preview_edit', 'qr_preview_edit_img', 'qr_preview_edit_link');
      });
    }

    var deleteModal = document.getElementById('deleteBankModal');
    if (deleteModal) {
      deleteModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        if (!button) return;
        document.getElementById('delete_bank_id').value = button.getAttribute('data-id') || '';
        document.getElementById('delete_bank_account').textContent = button.getAttribute('data-account_name') || 'this account';
        document.getElementById('delete_bank_date').textContent = button.getAttribute('data-trans_date') || 'this date';
      });
    }
  })();
</script>

<?php include "_footer.php"; ?>
