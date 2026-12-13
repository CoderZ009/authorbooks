<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
$adminTitle    = 'Assets';
$adminSubtitle = 'Manage site icon, favicon and author image';
$adminPage     = 'assets';
$msg = ''; $msgType = '';

$assets = [
    'icon'   => ['path' => __DIR__ . '/../assets/images/icon.png',          'label' => 'Site Icon',     'filename' => 'icon.png',    'web' => '/assets/images/icon.png',          'hint' => 'Shown in header & footer. Saved as icon.png.',         'accept' => 'image/*'],
    'favicon'=> ['path' => __DIR__ . '/../assets/images/favicon.ico',        'label' => 'Favicon',       'filename' => 'favicon.ico', 'web' => '/assets/images/favicon.ico',        'hint' => 'Browser tab icon. Saved as favicon.ico.',              'accept' => 'image/*,.ico'],
    'author' => ['path' => __DIR__ . '/../assets/images/author/pulkit.jpg',  'label' => 'Author Photo',  'filename' => 'pulkit.jpg',  'web' => '/assets/images/author/pulkit.jpg',  'hint' => 'Shown on About page & homepage. Saved as pulkit.jpg.', 'accept' => 'image/*'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $key    = $_POST['key'] ?? '';

    if (isset($assets[$key])) {
        $asset = $assets[$key];

        if ($action === 'delete') {
            if (file_exists($asset['path'])) {
                unlink($asset['path']);
                $msg = $asset['label'] . ' deleted.'; $msgType = 'danger';
            } else {
                $msg = 'File not found.'; $msgType = 'danger';
            }
        }

        if ($action === 'replace' && !empty($_FILES['file']['name'])) {
            $allowed = ['jpg','jpeg','png','webp','svg','ico'];
            $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                if (file_exists($asset['path'])) unlink($asset['path']);
                move_uploaded_file($_FILES['file']['tmp_name'], $asset['path']);
                $msg = $asset['label'] . ' updated successfully.'; $msgType = 'success';
            } else {
                $msg = 'Invalid file type.'; $msgType = 'danger';
            }
        }
    }
}

require __DIR__ . '/layout_top.php';
?>

<?php if ($msg): ?>
<div class="alert alert-<?= $msgType ?>" style="margin-bottom:1.5rem">
  <i class="fas fa-<?= $msgType==='success'?'check-circle':'exclamation-circle' ?>"></i> <?= htmlspecialchars($msg) ?>
</div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.5rem">
<?php foreach ($assets as $key => $a):
    $exists = file_exists($a['path']);
    $isImg  = in_array(pathinfo($a['path'], PATHINFO_EXTENSION), ['png','jpg','jpeg','webp','svg']);
?>
<div class="card">
  <div class="card-header"><h3><?= $a['label'] ?> <span style="font-size:.72rem;color:var(--text-muted);font-weight:400"><?= $a['filename'] ?></span></h3></div>
  <div class="card-body" style="text-align:center">

    <!-- Preview -->
    <?php if ($exists && $isImg): ?>
    <img src="<?= $a['web'] ?>?v=<?= time() ?>" alt="<?= $a['label'] ?>"
         style="max-width:120px;max-height:120px;object-fit:contain;border-radius:8px;border:2px solid rgba(201,168,76,.2);padding:.4rem;background:var(--dark4);margin-bottom:1.25rem">
    <?php elseif ($exists): ?>
    <div style="width:80px;height:80px;background:var(--dark4);border-radius:8px;display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem">
      <i class="fas fa-file" style="color:var(--gold);font-size:1.8rem"></i>
    </div>
    <?php else: ?>
    <div style="width:80px;height:80px;background:var(--dark4);border:2px dashed rgba(255,255,255,.1);border-radius:8px;display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem">
      <span style="color:var(--text-muted);font-size:.72rem">None</span>
    </div>
    <?php endif; ?>

    <!-- Upload form -->
    <form method="POST" enctype="multipart/form-data" class="admin-form" style="margin-bottom:.75rem">
      <input type="hidden" name="action" value="replace">
      <input type="hidden" name="key" value="<?= $key ?>">
      <div class="form-group" style="text-align:left">
        <input type="file" name="file" accept="<?= $a['accept'] ?>" required>
        <p class="form-hint"><?= $a['hint'] ?></p>
      </div>
      <button type="submit" class="btn btn-gold" style="width:100%">
        <i class="fas fa-upload"></i> <?= $exists ? 'Replace' : 'Upload' ?>
      </button>
    </form>

    <!-- Delete -->
    <?php if ($exists): ?>
    <form method="POST" id="delForm_<?= $key ?>">
      <input type="hidden" name="action" value="delete">
      <input type="hidden" name="key" value="<?= $key ?>">
    </form>
    <button class="btn btn-danger" style="width:100%"
            onclick="confirmDelete('delForm_<?= $key ?>','Delete <?= $a['label'] ?>?')">
      <i class="fas fa-trash"></i> Delete
    </button>
    <?php endif; ?>

  </div>
</div>
<?php endforeach; ?>
</div>

<?php require __DIR__ . '/layout_bottom.php'; ?>
