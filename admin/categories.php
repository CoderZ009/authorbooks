<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
$adminTitle    = 'Categories';
$adminSubtitle = 'Manage book categories';
$adminPage     = 'categories';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM categories WHERE id=?")->execute([(int)$_POST['id']]);
        $msg = 'Category deleted.';
    }
    if (in_array($action, ['add','edit'])) {
        $name       = trim($_POST['name'] ?? '');
        $slug       = slugify($name);
        $icon       = trim($_POST['icon'] ?? 'book');
        $sort       = (int)($_POST['sort_order'] ?? 0);
        $is_visible = isset($_POST['is_visible']) ? 1 : 0;
        if ($action === 'add') {
            $pdo->prepare("INSERT INTO categories (name,slug,icon,sort_order,is_visible) VALUES (?,?,?,?,?)")->execute([$name,$slug,$icon,$sort,$is_visible]);
            $msg = 'Category added.';
        } else {
            $id = (int)$_POST['id'];
            $pdo->prepare("UPDATE categories SET name=?,icon=?,sort_order=?,is_visible=? WHERE id=?")->execute([$name,$icon,$sort,$is_visible,$id]);
            $msg = 'Category updated.';
        }
    }
}

$cats = $pdo->query("SELECT c.*, (SELECT COUNT(*) FROM books WHERE category_id=c.id) as book_count FROM categories c ORDER BY sort_order")->fetchAll();
$editCat = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id=?"); $stmt->execute([(int)$_GET['edit']]);
    $editCat = $stmt->fetch();
}
require __DIR__ . '/layout_top.php';
?>
<?php if ($msg): ?><div class="alert alert-success" style="margin-bottom:1.5rem"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div><?php endif; ?>
<div class="two-col" style="align-items:start">

<!-- FORM -->
<div class="card">
  <div class="card-header"><h3><?= $editCat ? 'Edit Category' : 'Add Category' ?></h3>
    <?php if ($editCat): ?><a href="/admin/categories.php" class="btn btn-secondary btn-sm">+ New</a><?php endif; ?>
  </div>
  <div class="card-body">
  <form method="POST" class="admin-form">
    <input type="hidden" name="action" value="<?= $editCat ? 'edit' : 'add' ?>">
    <?php if ($editCat): ?><input type="hidden" name="id" value="<?= $editCat['id'] ?>"><?php endif; ?>
    <div class="form-group"><label>Name *</label><input type="text" name="name" value="<?= htmlspecialchars($editCat['name'] ?? '') ?>" required></div>
    <div class="form-row-2">
      <div class="form-group">
        <label>Icon</label>
        <input type="hidden" name="icon" id="iconValue" value="<?= htmlspecialchars($editCat['icon'] ?? 'book') ?>">
        <div class="icon-picker-wrap">
          <div class="icon-picker-trigger" id="iconPickerTrigger">
            <i class="fas fa-<?= htmlspecialchars($editCat['icon'] ?? 'book') ?>" id="iconPreview"></i>
            <span id="iconLabel"><?= htmlspecialchars($editCat['icon'] ?? 'book') ?></span>
            <i class="fas fa-chevron-down" style="margin-left:auto;font-size:.75rem"></i>
          </div>
          <div class="icon-picker-dropdown" id="iconPickerDropdown">
            <input type="text" id="iconSearch" placeholder="Search icons..." autocomplete="off">
            <div class="icon-grid" id="iconGrid"></div>
          </div>
        </div>
      </div>
      <div class="form-group"><label>Sort Order</label><input type="number" name="sort_order" value="<?= (int)($editCat['sort_order'] ?? 0) ?>" min="0"></div>
    </div>

<style>
.icon-picker-wrap{position:relative}
.icon-picker-trigger{display:flex;align-items:center;gap:.6rem;background:var(--dark4);border:1px solid rgba(255,255,255,.08);border-radius:var(--radius);padding:.7rem 1rem;cursor:pointer;transition:border-color var(--trans)}
.icon-picker-trigger:hover{border-color:var(--gold)}
.icon-picker-trigger i:first-child{color:var(--gold);font-size:1rem;width:16px;text-align:center}
.icon-picker-trigger span{font-size:.88rem;color:var(--text)}
.icon-picker-dropdown{display:none;position:absolute;top:calc(100% + 4px);left:0;right:0;background:var(--dark3);border:1px solid rgba(201,168,76,.2);border-radius:var(--radius);z-index:200;box-shadow:0 8px 24px rgba(0,0,0,.5)}
.icon-picker-dropdown.open{display:block}
.icon-picker-dropdown input{width:100%;background:var(--dark4);border:none;border-bottom:1px solid rgba(255,255,255,.06);padding:.6rem 1rem;color:var(--text);font-size:.85rem;border-radius:var(--radius) var(--radius) 0 0}
.icon-picker-dropdown input:focus{outline:none}
.icon-grid{display:grid;grid-template-columns:1fr;gap:2px;padding:.5rem;max-height:260px;overflow-y:auto}
.icon-opt{display:flex;flex-direction:row;align-items:center;gap:.6rem;padding:.5rem .75rem;border-radius:6px;cursor:pointer;transition:background var(--trans)}
.icon-opt:hover{background:rgba(201,168,76,.15)}
.icon-opt.selected{background:rgba(201,168,76,.2);outline:1px solid var(--gold)}
.icon-opt i{font-size:1rem;color:var(--gold);width:16px;text-align:center;flex-shrink:0}
.icon-opt span{font-size:.8rem;color:var(--text-muted)}
</style>

<script>
(function(){
  const icons = [
    'book','book-open','feather','pen','pen-fancy','pencil-alt',
    'moon','star','sun','cloud','rainbow','snowflake',
    'heart','brain','eye','skull','ghost','dragon',
    'rocket','compass','map','globe','mountain','leaf',
    'bolt','fire','wind','flask','atom','vial',
    'search','user-secret','fingerprint','shield','lock','key',
    'laugh','smile','theater-masks','music','film','camera',
    'landmark','scroll','crown','chess-knight','dice','puzzle-piece',
    'child','baby','users','user','running','bicycle',
    'ambulance','hospital','pills','dna','virus','microscope',
    'exclamation-triangle','radiation','biohazard','crosshairs','ban','flag'
  ];

  const grid = document.getElementById('iconGrid');
  const search = document.getElementById('iconSearch');
  const trigger = document.getElementById('iconPickerTrigger');
  const dropdown = document.getElementById('iconPickerDropdown');
  const hiddenInput = document.getElementById('iconValue');
  const preview = document.getElementById('iconPreview');
  const label = document.getElementById('iconLabel');
  let current = hiddenInput.value;

  function renderIcons(filter) {
    grid.innerHTML = '';
    icons.filter(i => i.includes(filter||'')).forEach(name => {
      const el = document.createElement('div');
      el.className = 'icon-opt' + (name === current ? ' selected' : '');
      el.innerHTML = `<i class="fas fa-${name}"></i><span>${name}</span>`;
      el.addEventListener('click', () => {
        current = name;
        hiddenInput.value = name;
        preview.className = `fas fa-${name}`;
        label.textContent = name;
        dropdown.classList.remove('open');
        grid.querySelectorAll('.icon-opt').forEach(e => e.classList.remove('selected'));
        el.classList.add('selected');
      });
      grid.appendChild(el);
    });
  }

  renderIcons();
  search.addEventListener('input', () => renderIcons(search.value.toLowerCase()));
  trigger.addEventListener('click', () => dropdown.classList.toggle('open'));
  document.addEventListener('click', e => {
    if (!trigger.contains(e.target) && !dropdown.contains(e.target))
      dropdown.classList.remove('open');
  });
})();
</script>
    <div class="form-group"><div class="form-check"><input type="checkbox" name="is_visible" id="vis" <?= ($editCat['is_visible'] ?? 1) ? 'checked' : '' ?>><label for="vis">Visible on site</label></div></div>
    <button type="submit" class="btn btn-gold" style="width:100%"><i class="fas fa-<?= $editCat ? 'save' : 'plus' ?>"></i> <?= $editCat ? 'Update' : 'Add Category' ?></button>
  </form>
  </div>
</div>

<!-- TABLE -->
<div class="card">
  <div class="card-header"><h3>All Categories</h3></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Icon</th><th>Name</th><th>Books</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($cats as $c): ?>
        <tr>
          <td><i class="fas fa-<?= htmlspecialchars($c['icon']) ?>" style="color:var(--gold)"></i></td>
          <td><?= htmlspecialchars($c['name']) ?></td>
          <td><?= $c['book_count'] ?></td>
          <td><?= $c['sort_order'] ?></td>
          <td><span class="badge <?= $c['is_visible'] ? 'badge-green' : 'badge-red' ?>"><?= $c['is_visible'] ? 'Visible' : 'Hidden' ?></span></td>
          <td>
            <div class="actions">
              <a href="?edit=<?= $c['id'] ?>" class="btn btn-edit btn-sm"><i class="fas fa-pen"></i></a>
              <form method="POST" id="delc<?= $c['id'] ?>" style="display:inline">
                <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $c['id'] ?>">
              </form>
              <button class="btn btn-danger btn-sm" onclick="confirmDelete('delc<?= $c['id'] ?>','Delete &quot;<?= addslashes($c['name']) ?>&quot;? All books in this category will become uncategorised.')"><i class="fas fa-trash"></i></button>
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
