<?php
require_once(__DIR__ . '/../config/db.php');
$app = require __DIR__ . '/../config/app.php';
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/audit.php');
require_role(['admin']);

$err = null;
$ok = null;

$pdo->exec("
  CREATE TABLE IF NOT EXISTS app_settings (
    name VARCHAR(100) PRIMARY KEY,
    value TEXT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$current_name = $app['app_name'];
$script_dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$base_url = preg_replace('#/public$#', '', $script_dir);
if ($base_url === '' || $base_url === '.') {
  $base_url = rtrim((string)($app['base_url'] ?? ''), '/');
}
$base_url = '/' . ltrim($base_url, '/');
$base_url = $base_url === '/' ? '' : $base_url;
$uploads_dir = $app['uploads_dir'] ?? (__DIR__ . '/../public/uploads');
$public_uploads_dir = $uploads_dir;
$public_uploads_url = rtrim($script_dir, '/') . '/uploads';
$settings = [
  'login_bg_color' => '#f5f6fa',
  'login_bg_image' => '',
  'receipt_branch' => 'Branch 1',
  'receipt_address_1' => 'SSS Bldg., Veterans Ave., Camino',
  'receipt_address_2' => 'Nuevo, Zamboanga City',
  'receipt_tin' => '0123-863-672-004',
  'auto_print_receipt' => '1',
];
try {
  $stmt = $pdo->prepare("SELECT name, value FROM app_settings WHERE name IN ('app_name','login_bg_color','login_bg_image','receipt_branch','receipt_address_1','receipt_address_2','receipt_tin','auto_print_receipt')");
  $stmt->execute();
  foreach ($stmt->fetchAll() as $row) {
    if ($row['name'] === 'app_name' && $row['value'] !== '') {
      $current_name = $row['value'];
      continue;
    }
    if (array_key_exists($row['name'], $settings)) {
      $settings[$row['name']] = $row['value'];
    }
  }
} catch (Throwable $e) {
  $current_name = $app['app_name'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  try {
    $new_name = trim($_POST['app_name'] ?? '');
    $login_bg_color = trim($_POST['login_bg_color'] ?? '');
    $login_bg_image = trim($_POST['login_bg_image'] ?? '');
    $receipt_branch = trim($_POST['receipt_branch'] ?? '');
    $receipt_address_1 = trim($_POST['receipt_address_1'] ?? '');
    $receipt_address_2 = trim($_POST['receipt_address_2'] ?? '');
    $receipt_tin = trim($_POST['receipt_tin'] ?? '');
    $auto_print_receipt = !empty($_POST['auto_print_receipt']) ? '1' : '0';
    if ($new_name === '') {
      throw new Exception("App name is required.");
    }
    if ($login_bg_color !== '' && !preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $login_bg_color)) {
      throw new Exception("Login background color must be a hex value (e.g. #f5f6fa).");
    }

    if (!empty($_FILES['login_bg_file']) && ($_FILES['login_bg_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
      if (($_FILES['login_bg_file']['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new Exception("Login background upload failed.");
      }
      $tmp = $_FILES['login_bg_file']['tmp_name'];
      $info = @getimagesize($tmp);
      if (!$info || empty($info['mime'])) {
        throw new Exception("Login background must be an image.");
      }
      $type = $info[2] ?? 0;
      $ext_map = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG => 'png',
        IMAGETYPE_GIF => 'gif',
        IMAGETYPE_WEBP => 'webp',
      ];
      if (!array_key_exists($type, $ext_map)) {
        throw new Exception("Unsupported image type.");
      }
      $dir = rtrim($public_uploads_dir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'login_bg';
      if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        throw new Exception("Unable to create upload directory.");
      }
      $filename = 'login-bg-' . bin2hex(random_bytes(8)) . '.' . $ext_map[$type];
      $dest = $dir . DIRECTORY_SEPARATOR . $filename;
      if (!move_uploaded_file($tmp, $dest)) {
        throw new Exception("Failed to save uploaded image.");
      }
      $login_bg_image = rtrim($public_uploads_url, '/') . '/login_bg/' . $filename;
    }

    $stmt = $pdo->prepare("
      INSERT INTO app_settings (name, value)
      VALUES (?, ?)
      ON DUPLICATE KEY UPDATE value = VALUES(value)
    ");
    $stmt->execute(['app_name', $new_name]);
    $stmt->execute(['login_bg_color', $login_bg_color]);
    $stmt->execute(['login_bg_image', $login_bg_image]);
    $stmt->execute(['receipt_branch', $receipt_branch]);
    $stmt->execute(['receipt_address_1', $receipt_address_1]);
    $stmt->execute(['receipt_address_2', $receipt_address_2]);
    $stmt->execute(['receipt_tin', $receipt_tin]);
    $stmt->execute(['auto_print_receipt', $auto_print_receipt]);
    audit($pdo, $_SESSION['uid'] ?? null, "UPDATE_APP_NAME", "app_settings", null, $new_name);
    $current_name = $new_name;
    $settings['login_bg_color'] = $login_bg_color;
    $settings['login_bg_image'] = $login_bg_image;
    $settings['receipt_branch'] = $receipt_branch;
    $settings['receipt_address_1'] = $receipt_address_1;
    $settings['receipt_address_2'] = $receipt_address_2;
    $settings['receipt_tin'] = $receipt_tin;
    $settings['auto_print_receipt'] = $auto_print_receipt;
    $ok = "App name updated.";
  } catch (Exception $e) {
    $err = $e->getMessage();
  }
}

include "_header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Settings</h4>
</div>

<?php if($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<?php if($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

<div class="card shadow-sm">
  <div class="card-header">Application</div>
  <div class="card-body">
    <style>
      .login-bg-preview {
        border-radius: 12px;
        border: 1px solid #e7e8ec;
        min-height: 120px;
        background-size: cover;
        background-position: center;
        position: relative;
        overflow: hidden;
      }
      .login-bg-preview::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(120deg, rgba(255,255,255,0.1), rgba(255,255,255,0.35));
      }
      .login-bg-preview .preview-card {
        position: relative;
        z-index: 1;
        background: rgba(255,255,255,0.88);
        border-radius: 10px;
        padding: 12px 14px;
        max-width: 240px;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.18);
      }
      .login-bg-preview .preview-title {
        font-size: 0.85rem;
        font-weight: 600;
        margin: 0 0 4px;
      }
      .login-bg-preview .preview-subtitle {
        font-size: 0.75rem;
        color: #6c7077;
        margin: 0;
      }
    </style>
    <form method="post" class="row g-2" enctype="multipart/form-data">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
      <div class="col-md-6">
        <label class="form-label" for="app_name">App name</label>
        <input class="form-control" id="app_name" name="app_name" value="<?= htmlspecialchars($current_name) ?>" required>
        <div class="form-text">Shown in the navbar and browser title.</div>
      </div>
      <div class="col-md-6">
        <label class="form-label" for="receipt_branch">Receipt branch</label>
        <input class="form-control" id="receipt_branch" name="receipt_branch" value="<?= htmlspecialchars($settings['receipt_branch']) ?>" placeholder="Branch 1">
        <div class="form-text">Shown beside app name on printed receipt.</div>
      </div>
      <div class="col-md-6">
        <label class="form-label" for="receipt_address_1">Receipt address line 1</label>
        <input class="form-control" id="receipt_address_1" name="receipt_address_1" value="<?= htmlspecialchars($settings['receipt_address_1']) ?>" placeholder="SSS Bldg., Veterans Ave., Camino">
      </div>
      <div class="col-md-6">
        <label class="form-label" for="receipt_address_2">Receipt address line 2</label>
        <input class="form-control" id="receipt_address_2" name="receipt_address_2" value="<?= htmlspecialchars($settings['receipt_address_2']) ?>" placeholder="Nuevo, Zamboanga City">
      </div>
      <div class="col-md-4">
        <label class="form-label" for="receipt_tin">Receipt TIN</label>
        <input class="form-control" id="receipt_tin" name="receipt_tin" value="<?= htmlspecialchars($settings['receipt_tin']) ?>" placeholder="0123-863-672-004">
      </div>
      <div class="col-md-4 d-flex align-items-end">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="auto_print_receipt" name="auto_print_receipt" value="1" <?= ($settings['auto_print_receipt'] ?? '1') === '1' ? 'checked' : '' ?>>
          <label class="form-check-label" for="auto_print_receipt">Auto print after checkout</label>
          <div class="form-text">Automatically open print dialog after successful sale.</div>
        </div>
      </div>
      <div class="col-md-6">
        <label class="form-label" for="login_bg_color">Login background color</label>
        <input class="form-control" id="login_bg_color" name="login_bg_color" value="<?= htmlspecialchars($settings['login_bg_color']) ?>" placeholder="#f5f6fa">
        <div class="form-text">Hex color for the login page background.</div>
      </div>
      <div class="col-md-8">
        <label class="form-label" for="login_bg_image">Login background image (optional)</label>
        <input class="form-control" id="login_bg_image" name="login_bg_image" value="<?= htmlspecialchars($settings['login_bg_image']) ?>" placeholder="https://example.com/image.jpg">
        <div class="form-text">Image URL for the login page background. Leave blank to use color only.</div>
      </div>
      <div class="col-md-4">
        <label class="form-label" for="login_bg_file">Or upload image</label>
        <input class="form-control" id="login_bg_file" name="login_bg_file" type="file" accept="image/*">
        <div class="form-text">Uploading a file will override the URL above.</div>
      </div>
      <div class="col-12">
        <label class="form-label">Login background preview</label>
        <div class="login-bg-preview d-flex align-items-center p-3" id="login_bg_preview">
          <div class="preview-card">
            <div class="preview-title">Login</div>
            <div class="preview-subtitle">Preview updates as you edit</div>
          </div>
        </div>
      </div>
      <div class="col-12">
        <button class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
  (function () {
    var colorInput = document.getElementById('login_bg_color');
    var urlInput = document.getElementById('login_bg_image');
    var fileInput = document.getElementById('login_bg_file');
    var preview = document.getElementById('login_bg_preview');

    var setPreview = function (color, imageUrl) {
      if (!preview) return;
      preview.style.backgroundColor = color || '#f5f6fa';
      if (imageUrl) {
        preview.style.backgroundImage = "url('" + imageUrl + "')";
      } else {
        preview.style.backgroundImage = 'none';
      }
    };

    var updateFromInputs = function () {
      var color = (colorInput && colorInput.value) ? colorInput.value.trim() : '#f5f6fa';
      var url = (urlInput && urlInput.value) ? urlInput.value.trim() : '';
      setPreview(color, url);
    };

    if (colorInput) {
      colorInput.addEventListener('input', updateFromInputs);
    }
    if (urlInput) {
      urlInput.addEventListener('input', updateFromInputs);
    }
    if (fileInput) {
      fileInput.addEventListener('change', function () {
        if (fileInput.files && fileInput.files[0]) {
          var objectUrl = URL.createObjectURL(fileInput.files[0]);
          var color = (colorInput && colorInput.value) ? colorInput.value.trim() : '#f5f6fa';
          setPreview(color, objectUrl);
        } else {
          updateFromInputs();
        }
      });
    }

    updateFromInputs();
  })();
</script>

<?php include "_footer.php"; ?>
