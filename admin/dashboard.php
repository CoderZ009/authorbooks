<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
$adminTitle    = 'Dashboard';
$adminSubtitle = 'Welcome back, ' . ($_SESSION['admin_user'] ?? 'Admin');
$adminPage     = 'dashboard';

$totalBooks = $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
$totalCats  = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalReviews = $pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn();
$todayClicks  = $pdo->query("SELECT COUNT(*) FROM buy_clicks WHERE DATE(clicked_at)=CURDATE()")->fetchColumn();
$todayVisits  = $pdo->query("SELECT COUNT(*) FROM page_visits WHERE DATE(visited_at)=CURDATE()")->fetchColumn();
$liveUsers    = $pdo->query("SELECT COUNT(*) FROM live_sessions WHERE last_seen >= DATE_SUB(NOW(), INTERVAL 5 MINUTE)")->fetchColumn();

$recentBooks = $pdo->query("SELECT b.*, c.name as cat FROM books b LEFT JOIN categories c ON b.category_id=c.id ORDER BY b.created_at DESC LIMIT 5")->fetchAll();
$topPages    = $pdo->query("SELECT page, COUNT(*) as cnt FROM page_visits GROUP BY page ORDER BY cnt DESC LIMIT 5")->fetchAll();
$topClicks   = $pdo->query("SELECT b.title, COUNT(*) as cnt FROM buy_clicks bc JOIN books b ON bc.book_id=b.id GROUP BY b.id ORDER BY cnt DESC LIMIT 5")->fetchAll();

require __DIR__ . '/layout_top.php';
?>

<!-- SEO TOOLS BAR -->
<?php
$sitemapExists = file_exists(__DIR__ . '/../sitemap.xml');
if (isset($_GET['gen_sitemap'])) {
    include __DIR__ . '/../generate_sitemap.php';
    header('Location: /admin/dashboard.php?sitemap=1'); exit;
}
?>
<?php if (isset($_GET['sitemap'])): ?>
<div class="alert alert-success" style="margin-bottom:1.5rem"><i class="fas fa-check-circle"></i> sitemap.xml generated successfully.</div>
<?php endif; ?>
<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem;background:var(--dark3);border:1px solid rgba(201,168,76,.15);border-radius:var(--radius);padding:1rem 1.25rem;flex-wrap:wrap">
  <i class="fas fa-search" style="color:var(--gold)"></i>
  <span style="font-size:.88rem;color:var(--text-muted);flex:1">sitemap.xml &mdash;
  <?php if ($sitemapExists): ?><span style="color:var(--green)">exists &mdash; last updated <?= date('d M Y H:i', filemtime(__DIR__.'/../sitemap.xml')) ?></span>
  <?php else: ?><span style="color:var(--red)">not generated yet</span><?php endif; ?>
  </span>
  <a href="/admin/dashboard.php?gen_sitemap=1" class="btn btn-gold btn-sm"><i class="fas fa-sync"></i> Generate sitemap.xml</a>
  <?php if ($sitemapExists): ?>
  <a href="/sitemap.xml" target="_blank" class="btn btn-secondary btn-sm"><i class="fas fa-external-link-alt"></i> View</a>
  <?php endif; ?>
</div>

<!-- STAT CARDS -->
<div class="stat-cards">
  <div class="stat-card">
    <div class="stat-card-header">
      <div><p>Total Books</p><h3><?= $totalBooks ?></h3></div>
      <div class="stat-card-icon icon-gold"><i class="fas fa-book"></i></div>
    </div>
    <a href="/admin/books.php" style="font-size:.78rem;color:var(--text-muted)">Manage →</a>
  </div>
  <div class="stat-card">
    <div class="stat-card-header">
      <div><p>Categories</p><h3><?= $totalCats ?></h3></div>
      <div class="stat-card-icon icon-blue"><i class="fas fa-tags"></i></div>
    </div>
    <a href="/admin/categories.php" style="font-size:.78rem;color:var(--text-muted)">Manage →</a>
  </div>
  <div class="stat-card">
    <div class="stat-card-header">
      <div><p>Reviews</p><h3><?= $totalReviews ?></h3></div>
      <div class="stat-card-icon icon-orange"><i class="fas fa-star"></i></div>
    </div>
    <a href="/admin/reviews.php" style="font-size:.78rem;color:var(--text-muted)">Manage →</a>
  </div>
  <div class="stat-card">
    <div class="stat-card-header">
      <div><p>Today's Visits</p><h3><?= $todayVisits ?></h3></div>
      <div class="stat-card-icon icon-green"><i class="fas fa-eye"></i></div>
    </div>
    <a href="/admin/analytics.php" style="font-size:.78rem;color:var(--text-muted)">View →</a>
  </div>
  <div class="stat-card">
    <div class="stat-card-header">
      <div><p>Buy Clicks Today</p><h3><?= $todayClicks ?></h3></div>
      <div class="stat-card-icon icon-red"><i class="fab fa-google-play"></i></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-card-header">
      <div><p>Live Users</p><h3 class="live-count"><?= $liveUsers ?></h3></div>
      <div class="stat-card-icon icon-green"><i class="fas fa-circle" style="font-size:.7rem"></i></div>
    </div>
  </div>
</div>

<div class="two-col">
  <!-- RECENT BOOKS -->
  <div class="card">
    <div class="card-header">
      <h3>Recent Books</h3>
      <a href="/admin/books.php" class="btn btn-secondary btn-sm">View All</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Title</th><th>Category</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($recentBooks as $b): ?>
          <tr>
            <td><?= htmlspecialchars($b['title']) ?></td>
            <td><?= htmlspecialchars($b['cat'] ?? '—') ?></td>
            <td><span class="badge <?= $b['is_visible'] ? 'badge-green' : 'badge-red' ?>"><?= $b['is_visible'] ? 'Visible' : 'Hidden' ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- TOP PAGES -->
  <div class="card">
    <div class="card-header"><h3>Top Pages (All Time)</h3></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Page</th><th>Visits</th></tr></thead>
        <tbody>
          <?php foreach ($topPages as $p): ?>
          <tr><td><?= htmlspecialchars($p['page']) ?></td><td><?= $p['cnt'] ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require __DIR__ . '/layout_bottom.php'; ?>
