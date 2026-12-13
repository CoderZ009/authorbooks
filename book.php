<?php
require_once 'includes/functions.php';
$slug = trim($_GET['slug'] ?? '');
try {
    $book = $slug ? getBookBySlug($slug) : null;
} catch (Exception $e) {
    $book = null;
}
if (!$book) { header('Location: ' . BASE . '/releases'); exit; }
try {
    $reviews = getBookReviews($book['id']);
    $avg     = avgRating($book['id']);
} catch (Exception $e) {
    $reviews = [];
    $avg     = 0;
}
$pageTitle    = e($book['title']) . ' by Pulkit Khatri — ' . e($book['category_name'] ?? 'Book');
$metaDesc     = $book['short_desc'] ? e($book['short_desc']) : e(substr($book['description'], 0, 160));
$metaKeywords = e($book['title']) . ', Pulkit Khatri, ' . e($book['category_name'] ?? '') . ', ebook, Google Play Books, buy online';
$ogType       = 'book';
$ogImage      = !empty($book['cover_image']) && file_exists(__DIR__.'/'.$book['cover_image'])
                ? 'https://authorbooks.gt.tc/' . $book['cover_image'] : null;
$schemaJson   = json_encode([
  '@context'      => 'https://schema.org',
  '@type'         => 'Book',
  'name'          => $book['title'],
  'author'        => ['@type'=>'Person','name'=>'Pulkit Khatri'],
  'description'   => $book['short_desc'] ?: substr($book['description'],0,200),
  'genre'         => $book['category_name'] ?? '',
  'numberOfPages' => (int)($book['pages'] ?? 0) ?: null,
  'datePublished' => $book['published_date'] ?? null,
  'image'         => $ogImage,
  'url'           => 'https://authorbooks.gt.tc/book?slug=' . $book['slug'],
  'offers'        => $book['google_play_link'] ? [
    '@type'       => 'Offer',
    'url'         => $book['google_play_link'],
    'seller'      => ['@type'=>'Organization','name'=>'Google Play Books'],
  ] : null,
  'aggregateRating' => $avg > 0 ? [
    '@type'       => 'AggregateRating',
    'ratingValue' => $avg,
    'bestRating'  => 5,
    'ratingCount' => count($reviews),
  ] : null,
]);
trackPageVisit('/book/' . $slug);
?>
<?php require 'includes/header.php'; ?>

<div class="page-top"></div>

<section class="book-hero section">
  <div class="container">
    <div class="book-hero-inner">

      <!-- COVER -->
      <div class="book-cover-wrap">
        <a href="<?= BASE ?>/releases" class="btn btn-outline" style="width:100%;justify-content:center;margin-bottom:1rem">
          <i class="fas fa-arrow-left"></i> All Books
        </a>
        <img src="<?= BASE ?>/<?= e(coverUrl($book['cover_image'])) ?>" alt="<?= e($book['title']) ?>" onerror="this.src='<?= BASE ?>/assets/images/default-cover.svg'">
      </div>

      <!-- META -->
      <div class="book-meta">
        <div class="category-link">
          <?php $catSlugLink = slugify($book['category_name'] ?? ''); ?>
          <a href="<?= BASE ?>/releases?cat=<?= e($catSlugLink) ?>"><?= e($book['category_name'] ?? '') ?></a>
        </div>
        <h1><?= e($book['title']) ?></h1>

        <?php if ($avg > 0): ?>
        <div class="rating-row">
          <span class="stars"><?= starRating($avg) ?></span>
          <span class="count"><?= $avg ?> / 5 &nbsp;(<?= count($reviews) ?> reviews)</span>
        </div>
        <?php endif; ?>

        <div class="book-stats">
          <?php if ($book['pages']): ?>
          <div class="book-stat"><strong><?= (int)$book['pages'] ?></strong><span>Pages</span></div>
          <?php endif; ?>
          <?php if ($book['published_date']): ?>
          <div class="book-stat"><strong><?= date('Y', strtotime($book['published_date'])) ?></strong><span>Published</span></div>
          <?php endif; ?>
          <?php if ($book['category_name']): ?>
          <div class="book-stat"><strong><?= e($book['category_name']) ?></strong><span>Genre</span></div>
          <?php endif; ?>
        </div>

        <?php if ($book['short_desc']): ?>
        <p style="color:var(--gold);font-style:italic;margin-bottom:1rem"><?= e($book['short_desc']) ?></p>
        <?php endif; ?>

        <p class="book-description"><?= nl2br(e($book['description'])) ?></p>

        <?php
          $s1 = $book['sample_image_1'] ?? '';
          $s2 = $book['sample_image_2'] ?? '';
          $hasSample = !empty($s1) || !empty($s2);
        ?>
        <div class="book-btns-wrap" style="display:flex;gap:.75rem;flex-wrap:wrap;margin-top:1.5rem">
          <?php if (!empty($book['google_play_link'])): ?>
          <a href="<?= e($book['google_play_link']) ?>" target="_blank" rel="noopener"
             class="btn btn-gold buy-btn"
             onclick="trackBuy(<?= (int)$book['id'] ?>)">
            <i class="fab fa-google-play"></i> Buy on Google Play
          </a>
          <?php endif; ?>
          <?php if ($hasSample): ?>
          <button type="button" class="btn btn-outline" onclick="openSampleModal()">
            <i class="fas fa-book-open"></i> Read Sample
          </button>
          <?php endif; ?>
        </div>
        <style>
        @media(max-width:640px){
          .book-btns-wrap { flex-direction: column-reverse !important; }
        }
        </style>
      </div>
    </div>
  </div>
</section>

<!-- REVIEWS -->
<?php if ($reviews): ?>
<section class="reviews-section section">
  <div class="container">
    <p class="section-title">Reader <span>Reviews</span></p>
    <div class="divider"></div>
    <div class="reviews-grid">
      <?php foreach ($reviews as $r): ?>
      <div class="review-card">
        <div class="stars"><?= starRating($r['rating']) ?></div>
        <p><?= e($r['review_text']) ?></p>
        <div class="reviewer"><?= e($r['reviewer_name']) ?></div>
        <div class="date"><?= date('M Y', strtotime($r['created_at'])) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($hasSample): ?>
<?php
  $samples = [];
  if (!empty($s1)) $samples[] = BASE . '/' . sampleUrl($s1);
  if (!empty($s2)) $samples[] = BASE . '/' . sampleUrl($s2);
  $samplesJson = json_encode($samples);
?>
<div id="sampleModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.92);z-index:9999;overflow-y:auto;padding:2rem 1rem">
  <div style="max-width:1000px;margin:auto;position:relative">

    <button onclick="closeSampleModal()" style="position:absolute;top:0;right:0;background:none;border:none;color:#aaa;font-size:1.8rem;cursor:pointer;line-height:1;z-index:2">&times;</button>

    <p style="text-align:center;color:var(--gold);font-family:var(--font-head);font-size:1.1rem;letter-spacing:.05em;margin-bottom:1.5rem;padding-top:.25rem">
      <i class="fas fa-book-open" style="margin-right:.5rem"></i><?= e($book['title']) ?> &mdash; Sample Pages
    </p>

    <!-- Desktop: book spread -->
    <div id="sampleDesktop" style="display:flex;align-items:stretch;justify-content:center;filter:drop-shadow(0 20px 60px rgba(0,0,0,.8))">
      <?php if (!empty($samples[0])): ?>
      <div style="position:relative;flex:1;max-width:430px">
        <div style="position:absolute;top:0;right:0;width:18px;height:100%;background:linear-gradient(to right,rgba(0,0,0,.45),transparent);z-index:1;pointer-events:none"></div>
        <div style="position:absolute;top:0;left:0;width:0;height:0;border-style:solid;border-width:28px 28px 0 0;border-color:#1a1a1a transparent transparent transparent;z-index:2"></div>
        <img src="<?= e($samples[0]) ?>" alt="Sample page 1" style="display:block;width:100%;height:auto;border-radius:4px 0 0 4px;box-shadow:-6px 0 20px rgba(0,0,0,.5)">
        <div style="position:absolute;bottom:.5rem;left:50%;transform:translateX(-50%);color:rgba(255,255,255,.3);font-size:.7rem;letter-spacing:.1em">PAGE 1</div>
      </div>
      <?php endif; ?>
      <div style="width:14px;flex-shrink:0;background:linear-gradient(to right,#0d0d0d,#2a2a2a,#0d0d0d);box-shadow:inset 0 0 6px rgba(0,0,0,.8)"></div>
      <?php if (!empty($samples[1])): ?>
      <div style="position:relative;flex:1;max-width:430px">
        <div style="position:absolute;top:0;left:0;width:18px;height:100%;background:linear-gradient(to left,rgba(0,0,0,.45),transparent);z-index:1;pointer-events:none"></div>
        <div style="position:absolute;top:0;right:0;width:0;height:0;border-style:solid;border-width:0 28px 28px 0;border-color:transparent #1a1a1a transparent transparent;z-index:2"></div>
        <img src="<?= e($samples[1]) ?>" alt="Sample page 2" style="display:block;width:100%;height:auto;border-radius:0 4px 4px 0;box-shadow:6px 0 20px rgba(0,0,0,.5)">
        <div style="position:absolute;bottom:.5rem;left:50%;transform:translateX(-50%);color:rgba(255,255,255,.3);font-size:.7rem;letter-spacing:.1em">PAGE 2</div>
      </div>
      <?php endif; ?>
    </div>

    <!-- Mobile: single page with prev/next -->
    <div id="sampleMobile" style="display:none">
      <div style="position:relative;max-width:360px;margin:0 auto;filter:drop-shadow(0 12px 40px rgba(0,0,0,.8))">
        <div style="position:absolute;top:0;left:0;width:0;height:0;border-style:solid;border-width:24px 24px 0 0;border-color:#1a1a1a transparent transparent transparent;z-index:2"></div>
        <div style="position:absolute;top:0;right:0;width:0;height:0;border-style:solid;border-width:0 24px 24px 0;border-color:transparent #1a1a1a transparent transparent;z-index:2"></div>
        <img id="mobilePageImg" src="" alt="Sample page" style="display:block;width:100%;height:auto;border-radius:4px;box-shadow:0 4px 24px rgba(0,0,0,.6)">
        <div id="mobilePageLabel" style="position:absolute;bottom:.5rem;left:50%;transform:translateX(-50%);color:rgba(255,255,255,.3);font-size:.7rem;letter-spacing:.1em">PAGE 1</div>
      </div>
      <div style="display:flex;align-items:center;justify-content:center;gap:1.5rem;margin-top:1.25rem">
        <button id="btnPrev" onclick="mobilePage(-1)" style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);color:#fff;width:42px;height:42px;border-radius:50%;font-size:1rem;cursor:pointer;display:flex;align-items:center;justify-content:center">
          <i class="fas fa-chevron-left"></i>
        </button>
        <span id="mobilePageCounter" style="color:rgba(255,255,255,.4);font-size:.8rem">1 / <?= count($samples) ?></span>
        <button id="btnNext" onclick="mobilePage(1)" style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);color:#fff;width:42px;height:42px;border-radius:50%;font-size:1rem;cursor:pointer;display:flex;align-items:center;justify-content:center">
          <i class="fas fa-chevron-right"></i>
        </button>
      </div>
    </div>

    <p style="text-align:center;color:rgba(255,255,255,.2);font-size:.72rem;margin-top:1.25rem">Click outside to close</p>
  </div>
</div>

<style>
@media(max-width:640px){
  #sampleDesktop{display:none!important}
  #sampleMobile{display:block!important}
}
</style>

<script>
var _samples = <?= $samplesJson ?>;
var _mPage = 0;

function openSampleModal() {
  _mPage = 0;
  updateMobilePage();
  document.getElementById('sampleModal').style.display = 'block';
  document.body.style.overflow = 'hidden';
}
function closeSampleModal() {
  document.getElementById('sampleModal').style.display = 'none';
  document.body.style.overflow = '';
}
function mobilePage(dir) {
  _mPage = Math.max(0, Math.min(_samples.length - 1, _mPage + dir));
  updateMobilePage();
}
function updateMobilePage() {
  if (!_samples.length) return;
  document.getElementById('mobilePageImg').src = _samples[_mPage];
  document.getElementById('mobilePageLabel').textContent = 'PAGE ' + (_mPage + 1);
  document.getElementById('mobilePageCounter').textContent = (_mPage + 1) + ' / ' + _samples.length;
  document.getElementById('btnPrev').style.opacity = _mPage === 0 ? '.3' : '1';
  document.getElementById('btnNext').style.opacity = _mPage === _samples.length - 1 ? '.3' : '1';
}
document.getElementById('sampleModal').addEventListener('click', function(e) {
  if (e.target === this) closeSampleModal();
});
</script>
<?php endif; ?>

<button class="scroll-top" aria-label="Back to top"><i class="fas fa-chevron-up"></i></button>

<script>
function trackBuy(bookId) {
  fetch(BASE_JS + '/api/track_buy.php', { method:'POST', headers:{'Content-Type':'application/json'},
    body: JSON.stringify({ book_id: bookId }) });
}
</script>
<?php require 'includes/footer.php'; ?>
