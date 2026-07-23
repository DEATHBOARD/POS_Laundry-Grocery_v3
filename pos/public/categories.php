<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/audit.php');
require_role(['admin','inventory']);

$err = null;
$ok = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $action = $_POST['action'] ?? '';
  try {
    if ($action === 'add') {
      $name = trim($_POST['category_name'] ?? '');
      if ($name === '') throw new Exception("Category name is required.");
      $dup = $pdo->prepare("SELECT id FROM categories WHERE category_name = ? LIMIT 1");
      $dup->execute([$name]);
      if ($dup->fetchColumn()) {
        throw new Exception("Category already exists.");
      }
      $stmt = $pdo->prepare("INSERT INTO categories(category_name) VALUES (?)");
      $stmt->execute([$name]);
      $cid = (int)$pdo->lastInsertId();
      audit($pdo, $_SESSION['uid'], "CREATE_CATEGORY", "categories", $cid, $name);
      $ok = "Category added.";
    }

    if ($action === 'edit') {
      $id = (int)($_POST['id'] ?? 0);
      $name = trim($_POST['category_name'] ?? '');
      if ($id <= 0 || $name === '') throw new Exception("Category name is required.");
      $dup = $pdo->prepare("SELECT id FROM categories WHERE category_name = ? AND id <> ? LIMIT 1");
      $dup->execute([$name, $id]);
      if ($dup->fetchColumn()) {
        throw new Exception("Category already exists.");
      }
      $stmt = $pdo->prepare("UPDATE categories SET category_name=? WHERE id=?");
      $stmt->execute([$name, $id]);
      audit($pdo, $_SESSION['uid'], "UPDATE_CATEGORY", "categories", $id, $name);
      $ok = "Category updated.";
    }

    if ($action === 'delete') {
      $id = (int)($_POST['id'] ?? 0);
      if ($id <= 0) throw new Exception("Invalid category.");
      $cnt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id=?");
      $cnt->execute([$id]);
      if ((int)$cnt->fetchColumn() > 0) {
        throw new Exception("Cannot delete category in use by products.");
      }
      $stmt = $pdo->prepare("DELETE FROM categories WHERE id=?");
      $stmt->execute([$id]);
      audit($pdo, $_SESSION['uid'], "DELETE_CATEGORY", "categories", $id, "delete");
      $ok = "Category deleted.";
    }
  } catch (Exception $e) {
    $err = $e->getMessage();
  }
}

$rows = $pdo->query("SELECT id, category_name FROM categories ORDER BY category_name")->fetchAll();

include "_header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Categories</h4>
</div>

<?php if($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<?php if($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

<style>
  :root {
    --cat-surface: #ffffff;
    --cat-ink: #1b1b1b;
    --cat-muted: #6c7077;
    --cat-border: #e7e8ec;
    --cat-accent: #ff8a3d;
    --cat-accent-weak: #fff2e8;
    --cat-row: #fbfbfd;
  }
  .category-table {
    border-collapse: separate;
    border-spacing: 0 10px;
    color: var(--cat-ink);
  }
  .category-table thead th {
    background: linear-gradient(120deg, #fff7ef, #f4f7ff);
    color: #2a2f36;
    font-size: 0.75rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    border-bottom: 0;
  }
  .category-table tbody tr {
    background: var(--cat-surface);
    box-shadow: 0 6px 18px rgba(19, 24, 32, 0.06);
  }
  .category-table tbody tr td {
    border-top: 1px solid var(--cat-border);
    border-bottom: 1px solid var(--cat-border);
    padding: 0.9rem 1rem;
    vertical-align: middle;
  }
  .category-table tbody tr td:first-child {
    border-left: 1px solid var(--cat-border);
    border-top-left-radius: 12px;
    border-bottom-left-radius: 12px;
  }
  .category-table tbody tr td:last-child {
    border-right: 1px solid var(--cat-border);
    border-top-right-radius: 12px;
    border-bottom-right-radius: 12px;
  }
  .category-name {
    font-weight: 600;
    font-size: 1rem;
  }
  .cat-action-wrap {
    background: var(--cat-row);
    border: 1px dashed #e2d7cc;
    border-radius: 12px;
    padding: 0.6rem;
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    align-items: center;
  }
  .cat-action-wrap .form-control {
    min-width: 220px;
  }
  .cat-action-wrap .btn-outline-primary {
    border-color: var(--cat-accent);
    color: var(--cat-accent);
  }
  .cat-action-wrap .btn-outline-primary:hover {
    background: var(--cat-accent);
    color: #fff;
  }
  .cat-action-wrap .btn-outline-danger {
    border-color: #ff5e5e;
    color: #ff5e5e;
  }
  .cat-action-wrap .btn-outline-danger:hover {
    background: #ff5e5e;
    color: #fff;
  }
  @media (max-width: 768px) {
    .category-table {
      border-spacing: 0 12px;
    }
    .cat-action-wrap .form-control {
      min-width: 100%;
    }
  }
</style>

<div class="card shadow-sm mb-4">
  <div class="card-header">Add Category</div>
  <div class="card-body">
    <form method="post" class="row g-2">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
      <input type="hidden" name="action" value="add">
      <div class="col-md-6">
        <label class="form-label" for="category_name">Category name</label>
        <input class="form-control" id="category_name" name="category_name" required>
      </div>
      <div class="col-md-3 d-flex align-items-end">
        <button class="btn btn-primary w-100">Add</button>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-header">Category List</div>
  <div class="table-responsive">
    <table class="table category-table mb-0">
      <thead>
        <tr>
          <th>Name</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($rows as $r): ?>
          <tr>
            <td><div class="category-name"><?= htmlspecialchars($r['category_name']) ?></div></td>
            <td>
              <div class="cat-action-wrap">
                <div class="d-flex flex-wrap gap-2 align-items-center">
                  <span class="text-muted small">Quick actions</span>
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#editCategoryModal"
                    data-id="<?= (int)$r['id'] ?>"
                    data-name="<?= htmlspecialchars($r['category_name'], ENT_QUOTES) ?>"
                  >Edit</button>
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-danger"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteCategoryModal"
                    data-id="<?= (int)$r['id'] ?>"
                    data-name="<?= htmlspecialchars($r['category_name'], ENT_QUOTES) ?>"
                  >Delete</button>
                </div>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="editCategoryModalLabel">Edit Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
          <input type="hidden" name="action" value="edit">
          <input type="hidden" name="id" id="edit_category_id">
          <div class="mb-2">
            <label class="form-label" for="edit_category_name">Category name</label>
            <input class="form-control" id="edit_category_name" name="category_name" required>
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

<div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-labelledby="deleteCategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="deleteCategoryModalLabel">Delete Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" id="delete_category_id">
          <p class="mb-0">Delete <strong id="delete_category_name"></strong>? This cannot be undone.</p>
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
    var editModal = document.getElementById('editCategoryModal');
    if (editModal) {
      editModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        if (!button) return;
        document.getElementById('edit_category_id').value = button.getAttribute('data-id') || '';
        document.getElementById('edit_category_name').value = button.getAttribute('data-name') || '';
      });
    }

    var deleteModal = document.getElementById('deleteCategoryModal');
    if (deleteModal) {
      deleteModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        if (!button) return;
        document.getElementById('delete_category_id').value = button.getAttribute('data-id') || '';
        document.getElementById('delete_category_name').textContent = button.getAttribute('data-name') || 'this category';
      });
    }
  })();
</script>

<?php include "_footer.php"; ?>
