<?php
$catTitle     = $activeCat ? e($activeCat['name']).' Books' : 'All Books';
$pageTitle    = $catTitle . ' by Pulkit Khatri — Kids Stories, Thrillers & Fiction';
$metaDesc     = $activeCat
  ? 'Browse all ' . e($activeCat['name']) . ' books by Pulkit Khatri. Available on Google Play Books.'
  : 'Browse the complete collection of books by Pulkit Khatri — kids bedtime stories, psychological thrillers, medical thrillers and fiction. Available on Google Play Books.';
$metaKeywords = 'Pulkit Khatri books, ' . ($activeCat ? e($activeCat['name']).',' : '') . ' buy ebooks India, Google Play Books, thriller novels, kids stories';
$schemaJson   = json_encode([
  '@context' => 'https://schema.org',
  '@type'    => 'CollectionPage',
  'name'     => $catTitle . ' — Pulkit Khatri',
  'url'      => 'https://authorbooks.gt.tc/releases' . ($activeCat ? '?cat='.$activeCat['slug'] : ''),
  'author'   => ['@type'=>'Person','name'=>'Pulkit Khatri'],
]);
require_once 'includes/functions.php';
trackPageVisit('/releases');
$cats   = getCategories();
$catSlug = trim($_GET['cat'] ?? '');
$activeCat = null;
if ($catSlug) {
    foreach ($cats as $c) {
        if ($c['slug'] === $catSlug) { $activeCat = $c; break; }
    }
}
$books = $activeCat ? getBooksByCategory($activeCat['id']) : getAllBooks();
?>
<?php require 'includes/header.php'; ?>

<div style="padding:90px 0 1.5rem;background:var(--dark2);text-align:center">
  <div class="container">
    <div style="margin-bottom:1.5rem">
      <p class="section-title" style="margin:0;font-size:3rem">All <span>Books</span></p>
      <p style="color:var(--text-muted);font-size:.85rem;margin:.3rem 0 0">Every story Pulkit Khatri has crafted</p>
    </div>
    <!-- FILTER BAR -->
    <div class="filter-bar" style="margin-bottom:0;justify-content:center">
      <a href="<?= BASE ?>/releases" class="filter-btn <?= !$activeCat ? 'active' : '' ?>">All</a>
      <?php foreach ($cats as $c): ?>
      <a href="<?= BASE ?>/releases?cat=<?= e($c['slug']) ?>" class="filter-btn <?= ($activeCat && $activeCat['id']==$c['id']) ? 'active' : '' ?>">
        <?= e($c['name']) ?>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<section class="section" style="padding-top:2rem">
  <div class="container">
    <div class="releases-grid-wrap">
      <?php if ($books): ?>
      <div class="books-grid">
        <?php foreach ($books as $b): ?>
        <a href="<?= BASE ?>/book.php?slug=<?= e($b['slug']) ?>" class="book-card" data-cat="<?= $b['category_id'] ?>">
          <div class="book-cover">
            <img src="<?= BASE ?>/<?= e(cardCoverUrl($b['cover_card'] ?? null, $b['cover_image'])) ?>" alt="<?= e($b['title']) ?>" loading="lazy">
            <div class="book-overlay"><span class="btn btn-gold btn-sm">View Details</span></div>
          </div>
          <div class="book-info">
            <div class="cat-badge"><?= e($b['category_name'] ?? '') ?></div>
            <h3><?= e($b['title']) ?></h3>
            <div class="stars"><?= starRating(avgRating($b['id'])) ?></div>
          </div>
        </a>
        <?php endforeach; ?>
      </div>
      <?php else: ?>
      <div style="text-align:center;padding:4rem 0;color:var(--text-muted)">
        <i class="fas fa-book" style="font-size:3rem;margin-bottom:1rem;display:block;color:var(--dark4)"></i>
        <p>No books found in this category yet.</p>
        <a href="<?= BASE ?>/releases" class="btn btn-outline" style="margin-top:1rem">View All Books</a>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<button class="scroll-top" aria-label="Back to top"><i class="fas fa-chevron-up"></i></button>
<?php require 'includes/footer.php'; ?>
