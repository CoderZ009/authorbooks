<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
header('Content-Type: application/xml; charset=utf-8');

$base  = 'https://authorbooks.gt.tc';
$today = date('Y-m-d');

$books = $pdo->query("SELECT slug, published_date, created_at, cover_image, title FROM books WHERE is_visible=1 ORDER BY created_at DESC")->fetchAll();
$cats  = $pdo->query("SELECT slug FROM categories WHERE is_visible=1 ORDER BY sort_order")->fetchAll();

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset
  xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
  xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">

  <!-- Static pages -->
  <url>
    <loc><?= $base ?>/</loc>
    <lastmod><?= $today ?></lastmod>
    <changefreq>weekly</changefreq>
    <priority>1.0</priority>
    <image:image>
      <image:loc><?= $base ?>/assets/images/icon.png</image:loc>
      <image:title>Pulkit Khatri — Author Logo</image:title>
    </image:image>
    <image:image>
      <image:loc><?= $base ?>/assets/images/author/pulkit.jpg</image:loc>
      <image:title>Pulkit Khatri — Author Photo</image:title>
    </image:image>
  </url>
  <url>
    <loc><?= $base ?>/releases</loc>
    <lastmod><?= $today ?></lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.9</priority>
  </url>
  <url>
    <loc><?= $base ?>/about</loc>
    <lastmod><?= $today ?></lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.7</priority>
  </url>
  <url>
    <loc><?= $base ?>/contact</loc>
    <lastmod><?= $today ?></lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.5</priority>
  </url>

  <!-- Category filter pages -->
  <?php foreach ($cats as $c): ?>
  <url>
    <loc><?= $base ?>/releases?cat=<?= e($c['slug']) ?></loc>
    <lastmod><?= $today ?></lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.8</priority>
  </url>
  <?php endforeach; ?>

  <!-- Book pages -->
  <?php foreach ($books as $b):
    $lastmod = $b['published_date'] ?: date('Y-m-d', strtotime($b['created_at']));
  ?>
  <url>
    <loc><?= $base ?>/book?slug=<?= e($b['slug']) ?></loc>
    <lastmod><?= e($lastmod) ?></lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.85</priority>
    <?php if (!empty($b['cover_image'])): ?>
    <image:image>
      <image:loc><?= $base ?>/<?= e($b['cover_image']) ?></image:loc>
      <image:title><?= e($b['title']) ?> — Book Cover by Pulkit Khatri</image:title>
    </image:image>
    <?php endif; ?>
  </url>
  <?php endforeach; ?>

</urlset>
