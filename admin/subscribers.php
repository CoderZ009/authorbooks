<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
$adminTitle    = 'Subscribers';
$adminSubtitle = 'Newsletter subscribers';
$adminPage     = 'subscribers';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'delete') {
        $pdo->prepare("DELETE FROM subscribers WHERE id=?")->execute([(int)$_POST['id']]);
        $msg = 'Subscriber removed.';
    }
}

// CSV export
if (isset($_GET['export'])) {
    $rows = $pdo->query("SELECT name, email, subscribed_at FROM subscribers ORDER BY subscribed_at DESC")->fetchAll();
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="subscribers.csv"');
    echo "Name,Email,Date\n";
    foreach ($rows as $r) echo $r['name'] . ',' . $r['email'] . ',' . $r['subscribed_at'] . "\n";
    exit;
}

$subs = $pdo->query("SELECT * FROM subscribers ORDER BY subscribed_at DESC")->fetchAll();
require __DIR__ . '/layout_top.php';
?>
<?php if ($msg): ?><div class="alert alert-success" style="margin-bottom:1.5rem"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?></div><?php endif; ?>

<div class="card">
  <div class="card-header">
    <h3>Subscribers (<?= count($subs) ?>)</h3>
    <a href="?export=1" class="btn btn-secondary btn-sm"><i class="fas fa-download"></i> Export CSV</a>
  </div>
  <div class="table-wrap">
    <?php if ($subs): ?>
    <table>
      <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Date</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($subs as $i => $s): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><?= htmlspecialchars($s['name']) ?></td>
          <td><?= htmlspecialchars($s['email']) ?></td>
          <td><?= date('d M Y', strtotime($s['subscribed_at'])) ?></td>
          <td>
            <form method="POST" id="delsub<?= $s['id'] ?>" style="display:inline">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= $s['id'] ?>">
            </form>
            <button class="btn btn-danger btn-sm" onclick="confirmDelete('delsub<?= $s['id'] ?>')"><i class="fas fa-trash"></i></button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php else: ?>
    <div class="empty-state"><i class="fas fa-envelope"></i><p>No subscribers yet.</p></div>
    <?php endif; ?>
  </div>
</div>

<?php require __DIR__ . '/layout_bottom.php'; ?>
