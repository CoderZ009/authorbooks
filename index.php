<?php
$pageTitle    = 'Pulkit Khatri — Author | Kids Bedtime Stories, Thrillers & Fiction Books';
$metaDesc     = 'Discover books by Pulkit Khatri — soothing kids bedtime stories, gripping psychological thrillers, medical thrillers and fiction. Available on Google Play Books.';
$metaKeywords = 'Pulkit Khatri books, kids bedtime stories India, psychological thriller ebooks, medical thriller author, fiction novels Google Play, Indian ebook author';
$ogType       = 'website';
$schemaJson   = json_encode([
  '@context'  => 'https://schema.org',
  '@type'     => 'Person',
  'name'      => 'Pulkit Khatri',
  'url'       => 'https://authorbooks.gt.tc',
  'image'     => 'https://authorbooks.gt.tc/assets/images/author/pulkit.jpg',
  'jobTitle'  => 'Author',
  'description' => 'Indian author of kids bedtime stories, psychological thrillers, medical thrillers and fiction novels.',
  'sameAs'    => ['https://play.google.com/store/books'],
]);
require_once 'includes/functions.php';
trackPageVisit('/');
$slides   = getActiveSlides();
$latest   = getLatestBooks(6);
$cats     = getCategories();
$featured = getFeaturedBooks(6);
?>
<?php require 'includes/header.php'; ?>

<!-- HERO SLIDER -->
<section class="hero-slider">
  <?php foreach ($slides as $i => $s): ?>
  <?php $mobileBg = !empty($s['image_path_mobile']) ? slideUrl($s['image_path_mobile']) : slideUrl($s['image_path']); ?>
  <div class="slide" style="background-image:url('<?= BASE ?>/<?= e(slideUrl($s['image_path'])) ?>')" data-mobile-bg="<?= BASE ?>/<?= e($mobileBg) ?>">
    <div class="slide-overlay"></div>
    <div class="slide-content">
      <h1><?= e($s['caption']) ?></h1>
      <?php if ($s['sub_caption']): ?><p><?= e($s['sub_caption']) ?></p><?php endif; ?>
      <?php if ($s['link']): ?>
      <?php $slideLink = preg_match('#^https?://#', $s['link']) ? $s['link'] : BASE . '/' . ltrim($s['link'], '/'); ?>
      <a href="<?= e($slideLink) ?>" class="btn btn-gold"><i class="fas fa-book-open"></i> <?= e($s['btn_text'] ?: 'Explore Books') ?></a>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
  <?php if (count($slides) > 1): ?>
  <button class="slider-arrow slider-prev"><i class="fas fa-chevron-left"></i></button>
  <button class="slider-arrow slider-next"><i class="fas fa-chevron-right"></i></button>
  <div class="slider-dots">
    <?php foreach ($slides as $i => $s): ?><div class="slider-dot" data-index="<?= $i ?>"></div><?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>

<!-- NEW RELEASES TICKER -->
<?php if ($latest): ?>
<div class="new-releases-bar">
  <div class="container" style="overflow:hidden">
    <div class="releases-ticker">
      <span class="ticker-label"><i class="fas fa-star"></i> New Releases</span>
      <?php foreach (array_merge($latest, $latest) as $b): ?>
      <a href="<?= BASE ?>/book?slug=<?= e($b['slug']) ?>" class="ticker-item">
        <span class="ticker-dot"></span><?= e($b['title']) ?>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- CATEGORIES -->
<?php if ($cats): ?>
<section class="section category-section">
  <div class="container">
    <p class="section-title">Browse by <span>Category</span></p>
    <div class="divider"></div>
    <div class="cat-slider-wrap">
      <button class="cat-arrow cat-arrow-left"><i class="fas fa-chevron-left"></i></button>
      <div class="cat-slider">
        <?php foreach ($cats as $cat): ?>
        <a href="<?= BASE ?>/releases?cat=<?= e($cat['slug']) ?>" class="cat-card">
          <i class="fas fa-<?= e($cat['icon']) ?>"></i>
          <span><?= e($cat['name']) ?></span>
        </a>
        <?php endforeach; ?>
      </div>
      <button class="cat-arrow cat-arrow-right"><i class="fas fa-chevron-right"></i></button>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- FEATURED BOOKS -->
<?php if ($featured): ?>
<section class="section featured-section">
  <div class="container">
    <p class="section-title">Featured <span>Books</span></p>
    <p class="section-sub">Handpicked stories worth your time</p>
    <div class="books-grid">
      <?php foreach ($featured as $b): ?>
      <a href="<?= BASE ?>/book?slug=<?= e($b['slug']) ?>" class="book-card" data-cat="<?= $b['category_id'] ?>">
        <div class="book-cover">
          <img src="<?= BASE ?>/<?= e(cardCoverUrl($b['cover_card'] ?? null, $b['cover_image'])) ?>" alt="<?= e($b['title']) ?>" loading="lazy">
          <div class="book-overlay"><span class="btn btn-gold btn-sm">View Book</span></div>
        </div>
        <div class="book-info">
          <div class="cat-badge"><?= e($b['category_name'] ?? '') ?></div>
          <h3><?= e($b['title']) ?></h3>
          <div class="stars"><?= starRating(avgRating($b['id'])) ?></div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:2.5rem">
      <a href="<?= BASE ?>/releases" class="btn btn-outline"><i class="fas fa-books"></i> View All Books</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- AUTHOR CTA -->
<section class="author-cta">
  <div class="container">
    <div class="author-cta-inner">
      <img src="<?= BASE ?>/assets/images/author/pulkit.jpg" alt="Pulkit Khatri" class="author-cta-img"
           onerror="this.onerror=null;this.src='<?= BASE ?>/assets/images/author/placeholder.svg'">
      <div class="author-cta-text">
        <h2>Meet the <span style="color:var(--gold)">Author</span></h2>
        <p>Pulkit Khatri is a passionate storyteller who crafts worlds from whimsical bedtime tales for children to gripping psychological and medical thrillers for adults. His books have touched thousands of readers across the globe.</p>
        <div class="cta-btns">
          <a href="<?= BASE ?>/about" class="btn btn-gold"><i class="fas fa-user"></i> About Me</a>
          <a href="<?= BASE ?>/contact" class="btn btn-outline"><i class="fab fa-whatsapp"></i> Say Hello</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- NEWSLETTER -->
<section class="newsletter">
  <div class="container">
    <h2>Stay in the Loop</h2>
    <p>Get notified when new books drop. No spam — just stories.</p>
    <form class="newsletter-form" id="newsletterForm">
      <input type="text" id="newsletterName" placeholder="Your name" required>
      <input type="email" id="newsletterEmail" placeholder="your@email.com" required>
      <button type="submit" class="btn"><i class="fas fa-paper-plane"></i> Subscribe</button>
    </form>
    <p id="newsletterMsg" style="margin-top:.75rem;font-size:.9rem;font-weight:600;display:none"></p>
  </div>
</section>

<button class="scroll-top" aria-label="Back to top"><i class="fas fa-chevron-up"></i></button>
<?php require 'includes/footer.php'; ?>
