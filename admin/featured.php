<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
$adminTitle    = 'Featured Books';
$adminSubtitle = 'Control which books appear in the Featured section';
$adminPage     = 'featured';
$msg = '';

// Load current settings
$settings = $pdo->query("SELECT * FROM featured_settings WHERE id=1")->fetch();
if (!$settings) {
    $pdo->query("INSERT INTO featured_settings (id,mode,latest_count) VALUES (1,'latest',6)");
    $settings = ['mode'=>'latest','latest_count'=>6];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save_settings') {
        $mode  = $_POST['mode'] === 'manual' ? 'manual' : 'latest';
        $count = max(1, min(20, (int)($_POST['latest_count'] ?? 6)));
        $pdo->prepare("UPDATE featured_settings SET mode=?, latest_count=? WHERE id=1")->execute([$mode, $count]);
        $settings['mode'] = $mode;
        $settings['latest_count'] = $count;
        $msg = 'Settings saved.';
    }

    if ($action === 'add_manual') {
        $bid = (int)$_POST['book_id'];
        $max = (int)($pdo->query("SELECT COALESCE(MAX(sort_order),0) FROM featured_manual")->fetchColumn());
        try {
            $pdo->prepare("INSERT INTO featured_manual (book_id, sort_order) VALUES (?,?)")->execute([$bid, $max+1]);
            $msg = 'Book added to featured.';
        } catch (Exception $e) { $msg = 'Already in featured list.'; }
    }

    if ($action === 'remove_manual') {
        $pdo->prepare("DELETE FROM featured_manual WHERE book_id=?")->execute([(int)$_POST['book_id']]);
        $msg = 'Book removed.';
    }

    if ($action === 'save_order') {
        $ids = json_decode($_POST['order'] ?? '[]', true);
        foreach ($ids as $i => $bid) {
            $pdo->prepare("UPDATE featured_manual SET sort_order=? WHERE book_id=?")->execute([$i+1, (int)$bid]);
        }
        echo json_encode(['ok'=>true]); exit;
    }

    if ($action === 'save_manual_order') {
        $ids = explode(',', $_POST['order_csv'] ?? '');
        foreach ($ids as $i => $bid) {
            $pdo->prepare("UPDATE featured_manual SET sort_order=? WHERE book_id=?")->execute([$i+1, (int)$bid]);
        }
        $msg = 'Order saved.';
    }
}

$allBooks      = $pdo->query("SELECT b.*, c.name as cat FROM books b LEFT JOIN categories c ON b.category_id=c.id WHERE b.is_visible=1 ORDER BY b.title")->fetchAll();
$manualBooks   = $pdo->query("SELECT fm.*, b.title, b.cover_image, c.name as cat FROM featured_manual fm JOIN books b ON fm.book_id=b.id LEFT JOIN categories c ON b.category_id=c.id ORDER BY fm.sort_order")->fetchAll();
$manualIds     = array_column($manualBooks, 'book_id');
$availableBooks = array_filter($allBooks, fn($b) => !in_array($b['id'], $manualIds));

// Latest preview
$latestPreview = $pdo->prepare("SELECT b.*, c.name as cat FROM books b LEFT JOIN categories c ON b.category_id=c.id WHERE b.is_visible=1 ORDER BY b.published_date DESC, b.created_at DESC LIMIT ?");
$latestPreview->execute([(int)$settings['latest_count']]);
$latestPreview = $latestPreview->fetchAll();

require __DIR__ . '/layout_top.php';
?>

<?php if ($msg): ?>
<div class="alert alert-success" style="margin-bottom:1.5rem"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<!-- MODE SELECTOR -->
<div class="card" style="margin-bottom:1.5rem">
  <div class="card-header"><h3>Display Mode</h3></div>
  <div class="card-body">
    <form method="POST" class="admin-form">
      <input type="hidden" name="action" value="save_settings">
      <div style="display:flex;gap:1.5rem;flex-wrap:wrap;margin-bottom:1.5rem">

        <label style="display:flex;align-items:flex-start;gap:.75rem;cursor:pointer;flex:1;min-width:220px;background:var(--dark4);border:2px solid <?= $settings['mode']==='latest' ? 'var(--gold)' : 'rgba(255,255,255,.08)' ?>;border-radius:var(--radius);padding:1.25rem">
          <input type="radio" name="mode" value="latest" <?= $settings['mode']==='latest'?'checked':'' ?> style="margin-top:3px;accent-color:var(--gold)">
          <div>
            <strong style="color:var(--white);display:block;margin-bottom:.25rem"><i class="fas fa-clock" style="color:var(--gold);margin-right:.4rem"></i>Show Latest Published</strong>
            <span style="color:var(--text-muted);font-size:.82rem">Automatically shows the most recently published books by date.</span>
          </div>
        </label>

        <label style="display:flex;align-items:flex-start;gap:.75rem;cursor:pointer;flex:1;min-width:220px;background:var(--dark4);border:2px solid <?= $settings['mode']==='manual' ? 'var(--gold)' : 'rgba(255,255,255,.08)' ?>;border-radius:var(--radius);padding:1.25rem">
          <input type="radio" name="mode" value="manual" <?= $settings['mode']==='manual'?'checked':'' ?> style="margin-top:3px;accent-color:var(--gold)">
          <div>
            <strong style="color:var(--white);display:block;margin-bottom:.25rem"><i class="fas fa-hand-pointer" style="color:var(--gold);margin-right:.4rem"></i>Manually Select Books</strong>
            <span style="color:var(--text-muted);font-size:.82rem">Hand-pick books and drag to set the display order.</span>
          </div>
        </label>
      </div>

      <div id="latestCountWrap" style="display:<?= $settings['mode']==='latest' ? 'block' : 'none' ?>;margin-bottom:1.25rem">
        <label style="display:block;font-size:.82rem;font-weight:500;color:var(--text-muted);margin-bottom:.35rem">Number of books to show</label>
        <input type="number" name="latest_count" value="<?= (int)$settings['latest_count'] ?>" min="1" max="20" style="width:120px;background:var(--dark4);border:1px solid rgba(255,255,255,.08);border-radius:var(--radius);padding:.7rem 1rem;color:var(--text);font-size:.88rem">
      </div>

      <button type="submit" class="btn btn-gold"><i class="fas fa-save"></i> Save Settings</button>
    </form>
  </div>
</div>

<!-- LATEST PREVIEW -->
<div id="latestPreviewCard" style="margin-bottom:1.5rem;display:<?= $settings['mode']==='latest' ? 'block' : 'none' ?>">
  <div class="card">
    <div class="card-header"><h3>Preview — Latest <?= (int)$settings['latest_count'] ?> Books</h3></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>#</th><th>Cover</th><th>Title</th><th>Category</th><th>Published</th></tr></thead>
        <tbody>
          <?php foreach ($latestPreview as $i => $b): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><img src="/<?= htmlspecialchars(coverUrl($b['cover_image']??null)) ?>" class="book-thumb"></td>
            <td><?= htmlspecialchars($b['title']) ?></td>
            <td><?= htmlspecialchars($b['cat']??'—') ?></td>
            <td><?= $b['published_date'] ? date('d M Y', strtotime($b['published_date'])) : '—' ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- MANUAL SELECTION -->
<div id="manualCard" style="display:<?= $settings['mode']==='manual' ? 'block' : 'none' ?>">
  <div class="two-col" style="align-items:start">

    <!-- ADD BOOK -->
    <div class="card">
      <div class="card-header"><h3>Add Book to Featured</h3></div>
      <div class="card-body">
        <?php if ($availableBooks): ?>
        <form method="POST" class="admin-form">
          <input type="hidden" name="action" value="add_manual">
          <div class="form-group">
            <label>Select Book</label>
            <select name="book_id" required>
              <option value="">— Choose a book —</option>
              <?php foreach ($availableBooks as $b): ?>
              <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['title']) ?> (<?= htmlspecialchars($b['cat']??'No cat') ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <button type="submit" class="btn btn-gold" style="width:100%"><i class="fas fa-plus"></i> Add to Featured</button>
        </form>
        <?php else: ?>
        <p style="color:var(--text-muted);font-size:.88rem">All visible books are already in the featured list.</p>
        <?php endif; ?>
      </div>
    </div>

    <!-- CURRENT ORDER -->
    <div class="card">
      <div class="card-header">
        <h3>Featured Order (<?= count($manualBooks) ?> books)</h3>
        <span style="font-size:.75rem;color:var(--text-muted)"><i class="fas fa-grip-vertical"></i> Drag to reorder</span>
      </div>
      <div class="card-body" style="padding:.75rem">
        <?php if ($manualBooks): ?>
        <form method="POST" id="orderForm">
          <input type="hidden" name="action" value="save_manual_order">
          <input type="hidden" name="order_csv" id="orderCsv" value="<?= implode(',', array_column($manualBooks,'book_id')) ?>">
          <ul id="sortableList" style="list-style:none;padding:0;margin:0">
            <?php foreach ($manualBooks as $b): ?>
            <li data-id="<?= $b['book_id'] ?>" style="display:flex;align-items:center;gap:.75rem;padding:.6rem .5rem;background:var(--dark4);border-radius:6px;margin-bottom:.4rem;cursor:grab;border:1px solid rgba(255,255,255,.06)">
              <i class="fas fa-grip-vertical" style="color:var(--text-muted);flex-shrink:0"></i>
              <img src="/<?= htmlspecialchars(coverUrl($b['cover_image']??null)) ?>" style="width:32px;height:44px;object-fit:cover;border-radius:4px;flex-shrink:0">
              <div style="flex:1;min-width:0">
                <div style="font-size:.85rem;color:var(--white);white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= htmlspecialchars($b['title']) ?></div>
                <div style="font-size:.72rem;color:var(--text-muted)"><?= htmlspecialchars($b['cat']??'') ?></div>
              </div>
              <button type="button" class="btn btn-danger btn-sm" title="Remove" onclick="removeManual(<?= $b['book_id'] ?>)"><i class="fas fa-times"></i></button>
            </li>
            <?php endforeach; ?>
          </ul>
          <button type="submit" class="btn btn-gold" style="width:100%;margin-top:.75rem"><i class="fas fa-save"></i> Save Order</button>
        </form>
        <?php else: ?>
        <div class="empty-state"><i class="fas fa-bookmark"></i><p>No books selected yet.</p></div>
        <?php endif; ?>
      </div>
    </div>

  </div>
</div>

<script>
// Remove book from manual featured
function removeManual(bookId) {
  const f = document.createElement('form');
  f.method = 'POST';
  f.innerHTML = '<input name="action" value="remove_manual"><input name="book_id" value="' + bookId + '">';
  document.body.appendChild(f);
  f.submit();
}

// Toggle mode UI
document.querySelectorAll('input[name="mode"]').forEach(r => {
  r.addEventListener('change', function() {
    const isLatest = this.value === 'latest';
    document.getElementById('latestCountWrap').style.display = isLatest ? '' : 'none';
    document.getElementById('latestPreviewCard').style.display = isLatest ? '' : 'none';
    document.getElementById('manualCard').style.display = isLatest ? 'none' : '';
    // update card borders
    document.querySelectorAll('input[name="mode"]').forEach(rb => {
      rb.closest('label').style.borderColor = rb.checked ? 'var(--gold)' : 'rgba(255,255,255,.08)';
    });
  });
});

// Drag and drop sort
(function() {
  const list = document.getElementById('sortableList');
  if (!list) return;
  let dragging = null;
  list.querySelectorAll('li').forEach(item => {
    item.addEventListener('dragstart', () => { dragging = item; item.style.opacity = '.4'; });
    item.addEventListener('dragend', () => { dragging = null; item.style.opacity = '1'; updateCsv(); });
    item.addEventListener('dragover', e => {
      e.preventDefault();
      const after = getDragAfter(list, e.clientY);
      if (after) list.insertBefore(dragging, after);
      else list.appendChild(dragging);
    });
    item.setAttribute('draggable', true);
  });
  function getDragAfter(container, y) {
    return [...container.querySelectorAll('li:not([style*="opacity: 0.4"])')].reduce((closest, child) => {
      const box = child.getBoundingClientRect();
      const offset = y - box.top - box.height / 2;
      return offset < 0 && offset > closest.offset ? {offset, element: child} : closest;
    }, {offset: Number.NEGATIVE_INFINITY}).element;
  }
  function updateCsv() {
    document.getElementById('orderCsv').value = [...list.querySelectorAll('li')].map(li => li.dataset.id).join(',');
  }
})();
</script>

<?php require __DIR__ . '/layout_bottom.php'; ?>
