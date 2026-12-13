<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$base  = 'https://authorbooks.gt.tc';
$today = date('Y-m-d');

$books = $pdo->query("SELECT slug, published_date, created_at, cover_image, title FROM books WHERE is_visible=1 ORDER BY created_at DESC")->fetchAll();
$cats  = $pdo->query("SELECT slug FROM categories WHERE is_visible=1 ORDER BY sort_order")->fetchAll();

ob_start();
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

// Homepage
echo "  <url>\n    <loc>{$base}/</loc>\n    <lastmod>{$today}</lastmod>\n    <changefreq>weekly</changefreq>\n    <priority>1.0</priority>\n";
echo "    <image:image>\n      <image:loc>{$base}/assets/images/icon.png</image:loc>\n      <image:title>Pulkit Khatri \xe2\x80\x94 Author Logo</image:title>\n    </image:image>\n";
echo "    <image:image>\n      <image:loc>{$base}/assets/images/author/pulkit.jpg</image:loc>\n      <image:title>Pulkit Khatri \xe2\x80\x94 Author Photo</image:title>\n    </image:image>\n  </url>\n";

// Static pages
$pages = [
    ['/releases', 'weekly', '0.9'],
    ['/about',    'monthly', '0.7'],
    ['/contact',  'monthly', '0.5'],
];
foreach ($pages as [$path, $freq, $pri]) {
    echo "  <url>\n    <loc>{$base}{$path}</loc>\n    <lastmod>{$today}</lastmod>\n    <changefreq>{$freq}</changefreq>\n    <priority>{$pri}</priority>\n  </url>\n";
}

// Category pages
foreach ($cats as $c) {
    $slug = htmlspecialchars($c['slug']);
    echo "  <url>\n    <loc>{$base}/releases?cat={$slug}</loc>\n    <lastmod>{$today}</lastmod>\n    <changefreq>weekly</changefreq>\n    <priority>0.8</priority>\n  </url>\n";
}

// Book pages
foreach ($books as $b) {
    $slug    = htmlspecialchars($b['slug']);
    $lastmod = $b['published_date'] ?: date('Y-m-d', strtotime($b['created_at']));
    $title   = htmlspecialchars($b['title']);
    echo "  <url>\n    <loc>{$base}/book?slug={$slug}</loc>\n    <lastmod>{$lastmod}</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.85</priority>\n";
    if (!empty($b['cover_image'])) {
        $img = htmlspecialchars($b['cover_image']);
        echo "    <image:image>\n      <image:loc>{$base}/{$img}</image:loc>\n      <image:title>{$title} \xe2\x80\x94 Book Cover by Pulkit Khatri</image:title>\n    </image:image>\n";
    }
    echo "  </url>\n";
}

echo '</urlset>';
$xml = ob_get_clean();

file_put_contents(__DIR__ . '/sitemap.xml', $xml);
echo "sitemap.xml generated successfully.";
