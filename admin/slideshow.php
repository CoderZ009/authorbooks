<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
$adminTitle    = 'Slideshow';
$adminSubtitle = 'Manage homepage hero images';
$adminPage     = 'slideshow';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $id   = (int)$_POST['id'];
        $row  = $pdo->prepare("SELECT image_path FROM slideshow WHERE id=?");
        $row->execute([$id]);
        $row  = $row->fetch();
        if ($row && file_exists(__DIR__ . '/../assets/images/slideshow/' . $row['image_path'])) unlink(__DIR__ . '/../assets/images/slideshow/' . $row['image_path']);
        $pdo->prepare("DELETE FROM slideshow WHERE id=?")->execute([$id]);
        $msg = 'Slide deleted.';
    }
    if ($action === 'toggle') {
        $pdo->prepare("UPDATE slideshow SET is_active = 1 - is_active WHERE id=?")->execute([(int)$_POST['id']]);
        $msg = 'Status updated.';
    }
    if (in_array($action, ['add','edit'])) {
        $caption     = trim($_POST['caption'] ?? '');
        $sub_caption = trim($_POST['sub_caption'] ?? '');
        $btn_text    = trim($_POST['btn_text'] ?? '');
        $link        = trim($_POST['link'] ?? '');
        $sort        = (int)($_POST['sort_order'] ?? 0);
        $is_active   = isset($_POST['is_active']) ? 1 : 0;
        $imgPath       = $_POST['existing_img'] ?? '';
        $imgPathMobile = $_POST['existing_img_mobile'] ?? '';

        foreach ([['slide_image', &$imgPath], ['slide_image_mobile', &$imgPathMobile]] as [$field, &$val]) {
            if (!empty($_FILES[$field]['name'])) {
                $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                    $suffix = ($field === 'slide_image_mobile') ? '_m' : '';
                    $filename = 'slide_' . uniqid() . $suffix . '.' . $ext;
                    move_uploaded_file($_FILES[$field]['tmp_name'], __DIR__ . '/../assets/images/slideshow/' . $filename);
                    $val = $filename;
                }
            }
        }

        if ($action === 'add') {
            if (!$imgPath) { $msg = 'Please upload an image.'; }
            else {
                $pdo->prepare("INSERT INTO slideshow (image_path,image_path_mobile,caption,sub_caption,btn_text,link,sort_order,is_active) VALUES (?,?,?,?,?,?,?,?)")
                    ->execute([$imgPath,$imgPathMobile,$caption,$sub_caption,$btn_text,$link,$sort,$is_active]);
                $msg = 'Slide added.';
            }
        } else {
            $id = (int)$_POST['id'];
            $pdo->prepare("UPDATE slideshow SET image_path=?,image_path_mobile=?,caption=?,sub_caption=?,btn_text=?,link=?,sort_order=?,is_active=? WHERE id=?")
                ->execute([$imgPath,$imgPathMobile,$caption,$sub_caption,$btn_text,$link,$sort,$is_active,$id]);
            $msg = 'Slide updated.';
        }
    }
}

$slides = $pdo->query("SELECT * FROM slideshow ORDER BY sort_order")->fetchAll();
$editSlide = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM slideshow WHERE id=?"); $stmt->execute([(int)$_GET['edit']]);
    $editSlide = $stmt->fetch();
}
require __DIR__ . '/layout_top.php';
?>
<?php if ($msg): ?><div class="alert alert-success" style="margin-bottom:1.5rem"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div><?php endif; ?>

<div class="two-col" style="align-items:start">

<!-- FORM -->
<div class="card">
  <div class="card-header"><h3><?= $editSlide ? 'Edit Slide' : 'Add Slide' ?></h3>
    <?php if ($editSlide): ?><a href="/admin/slideshow.php" class="btn btn-secondary btn-sm">+ New</a><?php endif; ?>
  </div>
  <div class="card-body">
  <form method="POST" enctype="multipart/form-data" class="admin-form">
    <input type="hidden" name="action" value="<?= $editSlide ? 'edit' : 'add' ?>">
    <?php if ($editSlide): ?>
    <input type="hidden" name="id" value="<?= $editSlide['id'] ?>">
    <input type="hidden" name="existing_img" value="<?= htmlspecialchars($editSlide['image_path']) ?>">
    <input type="hidden" name="existing_img_mobile" value="<?= htmlspecialchars($editSlide['image_path_mobile'] ?? '') ?>">
    <?php endif; ?>

    <div class="form-group">
      <label>Slide Image (Desktop) <?= $editSlide ? '(leave blank to keep)' : '*' ?></label>
      <?php if (!empty($editSlide['image_path'])): ?>
      <img src="/assets/images/slideshow/<?= htmlspecialchars($editSlide['image_path']) ?>" style="width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:6px;margin-bottom:.5rem">
      <?php endif; ?>
      <input type="file" name="slide_image" accept="image/*">
    </div>
    <div class="form-group">
      <label>Slide Image (Mobile) <small style="color:var(--text-muted)">(portrait ratio, optional)</small></label>
      <?php if (!empty($editSlide['image_path_mobile'])): ?>
      <img src="/assets/images/slideshow/<?= htmlspecialchars($editSlide['image_path_mobile']) ?>" style="width:100%;aspect-ratio:9/16;object-fit:cover;border-radius:6px;margin-bottom:.5rem">
      <?php endif; ?>
      <input type="file" name="slide_image_mobile" accept="image/*">
      <p class="form-hint">If left blank, desktop image is used on mobile too.</p>
    </div>
    <div class="form-group"><label>Main Caption</label><input type="text" name="caption" value="<?= htmlspecialchars($editSlide['caption'] ?? '') ?>"></div>
    <div class="form-group"><label>Sub Caption</label><input type="text" name="sub_caption" value="<?= htmlspecialchars($editSlide['sub_caption'] ?? '') ?>"></div>
    <div class="form-group"><label>Button Text</label><input type="text" name="btn_text" value="<?= htmlspecialchars($editSlide['btn_text'] ?? '') ?>" placeholder="e.g. Explore Books"></div>
    <div class="form-group"><label>Link (relative, e.g. releases.php)</label><input type="text" name="link" value="<?= htmlspecialchars($editSlide['link'] ?? '') ?>"></div>
    <div class="form-row-2">
      <div class="form-group"><label>Sort Order</label><input type="number" name="sort_order" value="<?= (int)($editSlide['sort_order'] ?? 0) ?>"></div>
      <div class="form-group" style="display:flex;align-items:flex-end;padding-bottom:.2rem">
        <div class="form-check"><input type="checkbox" name="is_active" id="isact" <?= ($editSlide['is_active'] ?? 1) ? 'checked' : '' ?>><label for="isact">Active</label></div>
      </div>
    </div>
    <button type="submit" class="btn btn-gold" style="width:100%"><i class="fas fa-<?= $editSlide ? 'save' : 'plus' ?>"></i> <?= $editSlide ? 'Update' : 'Add Slide' ?></button>
  </form>
  </div>
</div>

<!-- GRID -->
<div class="card">
  <div class="card-header"><h3>Slides (<?= count($slides) ?>)</h3></div>
  <div class="card-body">
    <div class="slideshow-grid">
      <?php foreach ($slides as $s): ?>
      <div class="slide-item">
        <img src="/assets/images/slideshow/<?= htmlspecialchars($s['image_path']) ?>" alt="" onerror="this.src='/assets/images/default-cover.svg'">
        <span class="badge-overlay badge <?= $s['is_active'] ? 'badge-green' : 'badge-red' ?>"><?= $s['is_active'] ? 'Active' : 'Off' ?></span>
        <div class="slide-item-info">
          <p><?= htmlspecialchars($s['caption'] ?: 'No caption') ?></p>
          <div class="actions">
            <a href="?edit=<?= $s['id'] ?>" class="btn btn-edit btn-sm"><i class="fas fa-pen"></i></a>
            <form method="POST" style="display:inline">
              <input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= $s['id'] ?>">
              <button class="btn btn-secondary btn-sm"><?= $s['is_active'] ? 'Disable' : 'Enable' ?></button>
            </form>
            <form method="POST" id="dels<?= $s['id'] ?>" style="display:inline">
              <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $s['id'] ?>">
            </form>
            <button class="btn btn-danger btn-sm" onclick="confirmDelete('dels<?= $s['id'] ?>')"><i class="fas fa-trash"></i></button>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

</div>
<?php require __DIR__ . '/layout_bottom.php'; ?>
