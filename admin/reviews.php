<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
$adminTitle    = 'Reviews';
$adminSubtitle = 'Manage reader reviews';
$adminPage     = 'reviews';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM reviews WHERE id=?")->execute([(int)$_POST['id']]);
        $msg = 'Review deleted.';
    }
    if ($action === 'toggle') {
        $id = (int)$_POST['id'];
        $pdo->prepare("UPDATE reviews SET is_visible = 1 - is_visible WHERE id=?")->execute([$id]);
        $msg = 'Visibility updated.';
    }
    if ($action === 'add') {
        $bid  = (int)$_POST['book_id'];
        $name = trim($_POST['reviewer_name'] ?? '');
        $rat  = min(5, max(1, (int)$_POST['rating']));
        $text = trim($_POST['review_text'] ?? '');
        $pdo->prepare("INSERT INTO reviews (book_id,reviewer_name,rating,review_text,is_visible) VALUES (?,?,?,?,1)")->execute([$bid,$name,$rat,$text]);
        $msg = 'Review added.';
    }
}

$reviews = $pdo->query("SELECT r.*, b.title as book_title FROM reviews r JOIN books b ON r.book_id=b.id ORDER BY r.created_at DESC")->fetchAll();
$books   = $pdo->query("SELECT id, title FROM books WHERE is_visible=1 ORDER BY title")->fetchAll();
require __DIR__ . '/layout_top.php';
?>
<?php if ($msg): ?><div class="alert alert-success" style="margin-bottom:1.5rem"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div><?php endif; ?>

<!-- ADD REVIEW FORM -->
<div class="card" style="margin-bottom:1.5rem">
  <div class="card-header"><h3>Add Review</h3></div>
  <div class="card-body">
  <form method="POST" class="admin-form">
    <input type="hidden" name="action" value="add">
    <div class="form-row-3">
      <div class="form-group">
        <label>Book *</label>
        <select name="book_id" required>
          <option value="">— Select Book —</option>
          <?php foreach ($books as $b): ?>
          <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['title']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Reviewer Name *</label>
        <input type="text" name="reviewer_name" required>
      </div>
      <div class="form-group">
        <label>Rating (1–5)</label>
        <select name="rating">
          <?php for ($i=5;$i>=1;$i--): ?><option value="<?= $i ?>"><?= $i ?> ★</option><?php endfor; ?>
        </select>
      </div>
    </div>
    <div class="form-group"><label>Review Text</label><textarea name="review_text" rows="2"></textarea></div>
    <button type="submit" class="btn btn-gold"><i class="fas fa-plus"></i> Add Review</button>
  </form>
  </div>
</div>

<!-- TABLE -->
<div class="card">
  <div class="card-header">
    <h3>All Reviews (<?= count($reviews) ?>)</h3>
    <div class="search-box"><i class="fas fa-search"></i><input id="tableSearch" placeholder="Search…"></div>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Book</th><th>Reviewer</th><th>Rating</th><th>Review</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($reviews as $r): ?>
        <tr>
          <td style="white-space:nowrap"><?= htmlspecialchars($r['book_title']) ?></td>
          <td><?= htmlspecialchars($r['reviewer_name']) ?></td>
          <td style="color:var(--gold)"><?= str_repeat('★',$r['rating']) ?></td>
          <td style="max-width:240px"><?= htmlspecialchars(substr($r['review_text'],0,80)) ?>…</td>
          <td style="white-space:nowrap"><?= date('d M Y', strtotime($r['created_at'])) ?></td>
          <td><span class="badge <?= $r['is_visible'] ? 'badge-green' : 'badge-red' ?>"><?= $r['is_visible'] ? 'Visible' : 'Hidden' ?></span></td>
          <td>
            <div class="actions">
              <form method="POST" style="display:inline">
                <input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= $r['id'] ?>">
                <button class="btn btn-secondary btn-sm"><?= $r['is_visible'] ? 'Hide' : 'Show' ?></button>
              </form>
              <form method="POST" id="delr<?= $r['id'] ?>" style="display:inline">
                <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>">
              </form>
              <button class="btn btn-danger btn-sm" onclick="confirmDelete('delr<?= $r['id'] ?>')"><i class="fas fa-trash"></i></button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/layout_bottom.php'; ?>
