<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title><?= $adminTitle ?? 'Admin' ?> — PK Admin</title>
  <link rel="icon" type="image/x-icon" href="/assets/images/favicon.ico">
  <link rel="shortcut icon" type="image/x-icon" href="/assets/images/favicon.ico">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body>
<div class="admin-wrapper">

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <img src="/assets/images/icon.png" alt="PK" style="width:44px;height:44px;border-radius:6px;object-fit:cover;flex-shrink:0">
    <span>Admin Panel</span>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section">Main</div>
    <a href="/admin/dashboard.php" class="<?= ($adminPage??'')==='dashboard'?'active':'' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <div class="nav-section">Content</div>
    <a href="/admin/books.php" class="<?= ($adminPage??'')==='books'?'active':'' ?>"><i class="fas fa-book"></i> Books</a>
    <a href="/admin/categories.php" class="<?= ($adminPage??'')==='categories'?'active':'' ?>"><i class="fas fa-tags"></i> Categories</a>
    <a href="/admin/reviews.php" class="<?= ($adminPage??'')==='reviews'?'active':'' ?>"><i class="fas fa-star"></i> Reviews</a>
    <a href="/admin/slideshow.php" class="<?= ($adminPage??'')==='slideshow'?'active':'' ?>"><i class="fas fa-images"></i> Slideshow</a>
    <a href="/admin/featured.php" class="<?= ($adminPage??'')==='featured'?'active':'' ?>"><i class="fas fa-bookmark"></i> Featured</a>
    <a href="/admin/assets.php" class="<?= ($adminPage??'')==='assets'?'active':'' ?>"><i class="fas fa-images"></i> Assets</a>
    <a href="/admin/subscribers.php" class="<?= ($adminPage??'')==='subscribers'?'active':'' ?>"><i class="fas fa-envelope"></i> Subscribers</a>
    <div class="nav-section">Analytics</div>
    <a href="/admin/analytics.php" class="<?= ($adminPage??'')==='analytics'?'active':'' ?>"><i class="fas fa-chart-line"></i> Analytics</a>
    <div class="nav-section">Account</div>
    <a href="/admin/settings.php" class="<?= ($adminPage??'')==='settings'?'active':'' ?>"><i class="fas fa-cog"></i> Settings</a>
  </nav>
  <div class="sidebar-footer">
    <a href="/admin/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</aside>

<!-- MAIN -->
<div class="admin-main">
<div class="topbar">
  <div class="topbar-left">
    <h1><?= $adminTitle ?? 'Dashboard' ?></h1>
    <p><?= $adminSubtitle ?? '' ?></p>
  </div>
  <div class="topbar-right">
    <span class="live-badge"><span class="live-dot"></span><span class="live-count">—</span> Live</span>
    <button id="sidebarToggle" style="background:none;border:none;color:var(--text-muted);font-size:1.2rem;cursor:pointer"><i class="fas fa-bars"></i></button>
    <a href="/" target="_blank" class="btn btn-secondary btn-sm"><i class="fas fa-external-link-alt"></i> View Site</a>
  </div>
</div>
<div class="page-content">
