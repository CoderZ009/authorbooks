<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
$adminTitle = 'Books';
$adminSubtitle = 'Add, edit and manage all ebooks';
$adminPage = 'books';
$msg = '';

// HANDLE ACTIONS
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("SELECT cover_image FROM books WHERE id=?");
        $stmt->execute([$id]);
        $book = $stmt->fetch();
        if ($book && $book['cover_image'] && file_exists(__DIR__ . '/../' . $book['cover_image'])) {
            unlink(__DIR__ . '/../' . $book['cover_image']);
        }
        $pdo->prepare("DELETE FROM books WHERE id=?")->execute([$id]);
        $msg = 'Book deleted.';
    }

    if (in_array($action, ['add', 'edit'])) {
        $title       = trim($_POST['title'] ?? '');
        $slug        = slugify($title);
        $cat_id      = (int)($_POST['category_id'] ?? 0) ?: null;
        $desc        = trim($_POST['description'] ?? '');
        $short_desc  = trim($_POST['short_desc'] ?? '');
        $gplay       = trim($_POST['google_play_link'] ?? '');
        $pages       = (int)($_POST['pages'] ?? 0);
        $pub_date    = $_POST['published_date'] ?? null;
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        $is_latest   = isset($_POST['is_latest']) ? 1 : 0;
        $is_visible  = isset($_POST['is_visible']) ? 1 : 0;
        $cover       = $_POST['existing_cover'] ?? '';
        $cover_card  = $_POST['existing_cover_card'] ?? '';
        $sample1     = $_POST['existing_sample1'] ?? '';
        $sample2     = $_POST['existing_sample2'] ?? '';
        $allowed     = ['jpg','jpeg','png','webp'];

        foreach ([['cover_image', &$cover, 'covers', 'tmp_cover'], ['cover_card_image', &$cover_card, 'covers', 'tmp_cover_card']] as [$field, &$val, $dir, $tmp]) {
            if (!empty($_FILES[$field]['name'])) {
                $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
                if (in_array($ext, $allowed)) {
                    $val = "assets/images/$dir/{$tmp}.{$ext}";
                    move_uploaded_file($_FILES[$field]['tmp_name'], __DIR__ . '/../' . $val);
                }
            }
        }
        foreach ([['sample_image_1', &$sample1], ['sample_image_2', &$sample2]] as [$field, &$val]) {
            if (!empty($_FILES[$field]['name'])) {
                $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
                if (in_array($ext, $allowed)) {
                    $tmp = 'assets/images/samples/tmp_' . $field . '.' . $ext;
                    move_uploaded_file($_FILES[$field]['tmp_name'], __DIR__ . '/../' . $tmp);
                    $val = $tmp;
                }
            }
        }

        // helper: rename file to bookId_suffix.ext
        $renameFile = function(string $tmpPath, int $bookId, string $suffix): string {
            $ext = pathinfo($tmpPath, PATHINFO_EXTENSION);
            $dir = str_contains($tmpPath, 'samples') ? 'assets/images/samples/' : 'assets/images/covers/';
            $filename = $bookId . '_' . $suffix . '.' . $ext;
            @rename(__DIR__ . '/../' . $tmpPath, __DIR__ . '/../' . $dir . $filename);
            return $filename;
        };

        if ($action === 'add') {
            $base = $slug; $i = 1;
            while ($pdo->prepare("SELECT id FROM books WHERE slug=?")->execute([$slug]) && $pdo->query("SELECT id FROM books WHERE slug='$slug'")->fetchColumn()) {
                $slug = $base . '-' . $i++;
            }
            $pdo->prepare("INSERT INTO books (title,slug,category_id,description,short_desc,cover_image,cover_card,sample_image_1,sample_image_2,google_play_link,pages,published_date,is_featured,is_latest,is_visible) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")
                ->execute([$title,$slug,$cat_id,$desc,$short_desc,$cover,$cover_card,$sample1,$sample2,$gplay,$pages,$pub_date,$is_featured,$is_latest,$is_visible]);
            $bookId = (int)$pdo->lastInsertId();
            if ($cover)      $cover      = $renameFile($cover,      $bookId, 'cover');
            if ($cover_card) $cover_card = $renameFile($cover_card, $bookId, 'cover_card');
            if ($sample1)    $sample1    = $renameFile($sample1,    $bookId, 'sample1');
            if ($sample2)    $sample2    = $renameFile($sample2,    $bookId, 'sample2');
            $pdo->prepare("UPDATE books SET cover_image=?,cover_card=?,sample_image_1=?,sample_image_2=? WHERE id=?")
                ->execute([$cover,$cover_card,$sample1,$sample2,$bookId]);
            $msg = 'Book added successfully.';
        } else {
            $id = (int)$_POST['id'];
            $existingCover     = $_POST['existing_cover'] ?? '';
            $existingCoverCard = $_POST['existing_cover_card'] ?? '';
            $existingSample1   = $_POST['existing_sample1'] ?? '';
            $existingSample2   = $_POST['existing_sample2'] ?? '';
            if ($cover      && $cover      !== $existingCover)     $cover      = $renameFile($cover,      $id, 'cover');
            if ($cover_card && $cover_card !== $existingCoverCard) $cover_card = $renameFile($cover_card, $id, 'cover_card');
            if ($sample1    && $sample1    !== $existingSample1)   $sample1    = $renameFile($sample1,    $id, 'sample1');
            if ($sample2    && $sample2    !== $existingSample2)   $sample2    = $renameFile($sample2,    $id, 'sample2');
            $pdo->prepare("UPDATE books SET title=?,category_id=?,description=?,short_desc=?,cover_image=?,cover_card=?,sample_image_1=?,sample_image_2=?,google_play_link=?,pages=?,published_date=?,is_featured=?,is_latest=?,is_visible=? WHERE id=?")
                ->execute([$title,$cat_id,$desc,$short_desc,$cover,$cover_card,$sample1,$sample2,$gplay,$pages,$pub_date,$is_featured,$is_latest,$is_visible,$id]);
            $msg = 'Book updated.';
        }
    }
}

$books = $pdo->query("SELECT b.*, c.name as cat FROM books b LEFT JOIN categories c ON b.category_id=c.id ORDER BY b.created_at DESC")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories WHERE is_visible=1 ORDER BY sort_order")->fetchAll();
$editBook = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id=?");
    $stmt->execute([(int)$_GET['edit']]);
    $editBook = $stmt->fetch();
}
require __DIR__ . '/layout_top.php';
?>

<?php if ($msg): ?>
<div class="alert alert-success" style="margin-bottom:1.5rem"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="two-col" style="align-items:start">

<!-- FORM -->
<div class="card">
  <div class="card-header"><h3><?= $editBook ? 'Edit Book' : 'Add New Book' ?></h3>
    <?php if ($editBook): ?><a href="/admin/books.php" class="btn btn-secondary btn-sm">+ New</a><?php endif; ?>
  </div>
  <div class="card-body">
  <form method="POST" enctype="multipart/form-data" class="admin-form">
    <input type="hidden" name="action" value="<?= $editBook ? 'edit' : 'add' ?>">
    <?php if ($editBook): ?><input type="hidden" name="id" value="<?= $editBook['id'] ?>">
    <input type="hidden" name="existing_cover" value="<?= htmlspecialchars($editBook['cover_image'] ?? '') ?>">
    <input type="hidden" name="existing_cover_card" value="<?= htmlspecialchars($editBook['cover_card'] ?? '') ?>">
    <input type="hidden" name="existing_sample1" value="<?= htmlspecialchars($editBook['sample_image_1'] ?? '') ?>">
    <input type="hidden" name="existing_sample2" value="<?= htmlspecialchars($editBook['sample_image_2'] ?? '') ?>"><?php endif; ?>
    <div class="form-group">
      <label>Title *</label>
      <input type="text" name="title" value="<?= htmlspecialchars($editBook['title'] ?? '') ?>" required>
    </div>
    <div class="form-group">
      <label>Short Description</label>
      <input type="text" name="short_desc" value="<?= htmlspecialchars($editBook['short_desc'] ?? '') ?>" placeholder="One-liner shown on cards">
    </div>
    <div class="form-group">
      <label>Full Description</label>
      <textarea name="description" rows="4"><?= htmlspecialchars($editBook['description'] ?? '') ?></textarea>
    </div>
    <div class="form-row-2">
      <div class="form-group">
        <label>Category</label>
        <select name="category_id">
          <option value="">— None —</option>
          <?php foreach ($categories as $c): ?>
          <option value="<?= $c['id'] ?>" <?= ($editBook['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Pages</label>
        <input type="number" name="pages" value="<?= (int)($editBook['pages'] ?? 0) ?>" min="0">
      </div>
    </div>
    <div class="form-group">
      <label>Google Play Link</label>
      <input type="url" name="google_play_link" value="<?= htmlspecialchars($editBook['google_play_link'] ?? '') ?>" placeholder="https://play.google.com/...">
    </div>
    <div class="form-group">
      <label>Published Date</label>
      <input type="date" name="published_date" value="<?= $editBook['published_date'] ?? '' ?>">
    </div>
    <div class="form-group">
      <label>Cover Image <small style="color:var(--text-muted)">(detail page — portrait ratio)</small></label>
      <?php if (!empty($editBook['cover_image'])): ?>
      <img src="/<?= htmlspecialchars(coverUrl($editBook['cover_image'])) ?>" class="cover-preview" style="margin-bottom:.5rem">
      <?php endif; ?>
      <input type="file" id="coverInput" name="cover_image" accept="image/*">
      <p class="form-hint">JPG, PNG or WebP. Leave blank to keep existing.</p>
    </div>
    <div class="form-group">
      <label>Card Cover Image <small style="color:var(--text-muted)">(book cards — square/landscape ratio, optional)</small></label>
      <?php if (!empty($editBook['cover_card'])): ?>
      <img src="/<?= htmlspecialchars(coverUrl($editBook['cover_card'])) ?>" class="cover-preview" style="margin-bottom:.5rem">
      <?php endif; ?>
      <input type="file" name="cover_card_image" accept="image/*">
      <p class="form-hint">If left blank, detail cover is used on cards too.</p>
    </div>
    <div class="form-group">
      <label>Sample Page 1</label>
      <?php if (!empty($editBook['sample_image_1'])): ?>
      <img src="/<?= htmlspecialchars(sampleUrl($editBook['sample_image_1'])) ?>" class="cover-preview" style="margin-bottom:.5rem">
      <?php endif; ?>
      <input type="file" name="sample_image_1" accept="image/*">
      <p class="form-hint">Leave blank to keep existing.</p>
    </div>
    <div class="form-group">
      <label>Sample Page 2</label>
      <?php if (!empty($editBook['sample_image_2'])): ?>
      <img src="/<?= htmlspecialchars(sampleUrl($editBook['sample_image_2'])) ?>" class="cover-preview" style="margin-bottom:.5rem">
      <?php endif; ?>
      <input type="file" name="sample_image_2" accept="image/*">
      <p class="form-hint">Leave blank to keep existing.</p>
    </div>
    <div class="form-group">
      <div class="form-check"><input type="checkbox" name="is_visible" id="vis" <?= ($editBook['is_visible'] ?? 1) ? 'checked' : '' ?>><label for="vis">Visible</label></div>
      <div class="form-check" style="margin-top:.5rem"><input type="checkbox" name="is_featured" id="feat" <?= !empty($editBook['is_featured']) ? 'checked' : '' ?>><label for="feat">Featured</label></div>
      <div class="form-check" style="margin-top:.5rem"><input type="checkbox" name="is_latest" id="lat" <?= !empty($editBook['is_latest']) ? 'checked' : '' ?>><label for="lat">Latest / New Release</label></div>
    </div>
    <button type="submit" class="btn btn-gold" style="width:100%">
      <i class="fas fa-<?= $editBook ? 'save' : 'plus' ?>"></i> <?= $editBook ? 'Update Book' : 'Add Book' ?>
    </button>
  </form>
  </div>
</div>

<!-- TABLE -->
<div class="card">
  <div class="card-header">
    <h3>All Books (<?= count($books) ?>)</h3>
    <div class="search-box"><i class="fas fa-search"></i><input id="tableSearch" placeholder="Search…"></div>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Cover</th><th>Title</th><th>Category</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($books as $b): ?>
        <tr>
          <td><img src="/<?= htmlspecialchars(coverUrl($b['cover_image'])) ?>" class="book-thumb" alt=""></td>
          <td><?= htmlspecialchars($b['title']) ?></td>
          <td><?= htmlspecialchars($b['cat'] ?? '—') ?></td>
          <td><span class="badge <?= $b['is_visible'] ? 'badge-green' : 'badge-red' ?>"><?= $b['is_visible'] ? 'Visible' : 'Hidden' ?></span></td>
          <td>
            <div class="actions">
              <a href="/admin/books.php?edit=<?= $b['id'] ?>" class="btn btn-edit btn-sm"><i class="fas fa-pen"></i></a>
              <form method="POST" id="del<?= $b['id'] ?>" style="display:inline">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $b['id'] ?>">
              </form>
              <button class="btn btn-danger btn-sm" onclick="confirmDelete('del<?= $b['id'] ?>','Delete &quot;<?= addslashes($b['title']) ?>&quot;?')"><i class="fas fa-trash"></i></button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

</div>
<?php require __DIR__ . '/layout_bottom.php'; ?>
