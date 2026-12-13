<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
date_default_timezone_set('Asia/Kolkata');
$adminTitle    = 'Analytics';
$adminSubtitle = 'Live users, page visits & buy clicks';
$adminPage     = 'analytics';

// Daily visits — last 14 days
$dailyVisits = $pdo->query("
    SELECT DATE(visited_at) as d, COUNT(*) as cnt
    FROM page_visits
    WHERE visited_at >= DATE_SUB(CURDATE(), INTERVAL 14 DAY)
    GROUP BY d ORDER BY d ASC
")->fetchAll();
$dvLabels = array_column($dailyVisits, 'd');
$dvData   = array_map('intval', array_column($dailyVisits, 'cnt'));

// Buy clicks per book
$clicksByBook = $pdo->query("
    SELECT b.title, COUNT(*) as cnt
    FROM buy_clicks bc JOIN books b ON bc.book_id=b.id
    GROUP BY b.id ORDER BY cnt DESC LIMIT 8
")->fetchAll();
$cbLabels = array_map(fn($r) => substr($r['title'],0,20), $clicksByBook);
$cbData   = array_column($clicksByBook, 'cnt');

// Top pages
$topPages = $pdo->query("SELECT page, COUNT(*) as cnt FROM page_visits WHERE page LIKE '%.php%' GROUP BY page ORDER BY cnt DESC LIMIT 10")->fetchAll();

// Live now
$liveNow  = $pdo->query("SELECT session_id, current_page, last_seen FROM live_sessions WHERE last_seen >= DATE_SUB(NOW(), INTERVAL 5 MINUTE) ORDER BY last_seen DESC")->fetchAll();

// Summary
$totalVisits  = $pdo->query("SELECT COUNT(*) FROM page_visits")->fetchColumn();
$todayVisits  = $pdo->query("SELECT COUNT(*) FROM page_visits WHERE DATE(visited_at)=CURDATE()")->fetchColumn();
$totalClicks  = $pdo->query("SELECT COUNT(*) FROM buy_clicks")->fetchColumn();
$todayClicks  = $pdo->query("SELECT COUNT(*) FROM buy_clicks WHERE DATE(clicked_at)=CURDATE()")->fetchColumn();

$adminExtraJs = '<script>
initVisitsChart(' . json_encode($dvLabels) . ',' . json_encode($dvData) . ');
initClicksChart(' . json_encode($cbLabels) . ',' . json_encode($cbData) . ');
</script>';

require __DIR__ . '/layout_top.php';
?>

<div class="stat-cards" style="margin-bottom:1.5rem">
  <div class="stat-card"><div class="stat-card-header"><div><p>Total Page Visits</p><h3><?= number_format($totalVisits) ?></h3></div><div class="stat-card-icon icon-blue"><i class="fas fa-eye"></i></div></div></div>
  <div class="stat-card"><div class="stat-card-header"><div><p>Today's Visits</p><h3><?= $todayVisits ?></h3></div><div class="stat-card-icon icon-green"><i class="fas fa-chart-line"></i></div></div></div>
  <div class="stat-card"><div class="stat-card-header"><div><p>Total Buy Clicks</p><h3><?= number_format($totalClicks) ?></h3></div><div class="stat-card-icon icon-gold"><i class="fab fa-google-play"></i></div></div></div>
  <div class="stat-card"><div class="stat-card-header"><div><p>Buy Clicks Today</p><h3><?= $todayClicks ?></h3></div><div class="stat-card-icon icon-red"><i class="fas fa-mouse-pointer"></i></div></div></div>
  <div class="stat-card"><div class="stat-card-header"><div><p>Live Users Now</p><h3 class="live-count"><?= count($liveNow) ?></h3></div><div class="stat-card-icon icon-green"><i class="fas fa-circle" style="font-size:.7rem"></i></div></div></div>
</div>

<!-- CHARTS -->
<div class="two-col" style="margin-bottom:1.5rem">
  <div class="card">
    <div class="card-header"><h3>Daily Page Visits (last 14 days)</h3></div>
    <div class="card-body"><div class="chart-wrap"><canvas id="visitsChart"></canvas></div></div>
  </div>
  <div class="card">
    <div class="card-header"><h3>Buy Clicks per Book</h3></div>
    <div class="card-body"><div class="chart-wrap"><canvas id="clicksChart"></canvas></div></div>
  </div>
</div>

<div class="two-col">
  <!-- TOP PAGES -->
  <div class="card">
    <div class="card-header"><h3>Top Pages</h3></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>#</th><th>Page</th><th>Visits</th></tr></thead>
        <tbody>
          <?php foreach ($topPages as $i => $p): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($p['page']) ?></td>
            <td><?= number_format($p['cnt']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- LIVE SESSIONS -->
  <div class="card">
    <div class="card-header"><h3>Live Users (last 5 min)</h3></div>
    <div class="table-wrap">
      <?php if ($liveNow): ?>
      <table>
        <thead><tr><th>Session</th><th>Page</th><th>Last Seen</th></tr></thead>
        <tbody>
          <?php foreach ($liveNow as $u): ?>
          <tr>
            <td><?= substr($u['session_id'],0,12) ?>…</td>
            <td><?= htmlspecialchars($u['current_page']) ?></td>
            <td><?= date('H:i:s', strtotime($u['last_seen'])) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
      <div class="empty-state"><i class="fas fa-users-slash"></i><p>No active users right now.</p></div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require __DIR__ . '/layout_bottom.php'; ?>
