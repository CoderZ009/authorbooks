<?php
$pageTitle    = 'About Pulkit Khatri — Indian Author of Thrillers & Kids Stories';
$metaDesc     = 'Meet Pulkit Khatri — Indian author of kids bedtime stories, psychological thrillers and medical thrillers. 5+ books published, 1000+ readers across India.';
$metaKeywords = 'Pulkit Khatri author, Indian thriller writer, kids story author India, about Pulkit Khatri, ebook author India';
$ogImage      = 'https://authorbooks.gt.tc/assets/images/author/pulkit.jpg';
$schemaJson   = json_encode([
  '@context'       => 'https://schema.org',
  '@type'          => 'ProfilePage',
  'mainEntity'     => [
    '@type'        => 'Person',
    'name'         => 'Pulkit Khatri',
    'image'        => 'https://authorbooks.gt.tc/assets/images/author/pulkit.jpg',
    'jobTitle'     => 'Author',
    'nationality'  => 'Indian',
    'description'  => 'Author of kids bedtime stories, psychological thrillers, medical thrillers and fiction novels.',
    'url'          => 'https://authorbooks.gt.tc/about',
  ],
]);
require_once 'includes/functions.php';
trackPageVisit('/about');
?>
<?php require 'includes/header.php'; ?>

<section class="about-hero">
  <div class="container">
    <div class="about-hero-inner">
      <div class="about-hero-img">
        <img src="<?= BASE ?>/assets/images/author/pulkit.jpg" alt="Pulkit Khatri"
             onerror="this.onerror=null;this.src='<?= BASE ?>/assets/images/author/placeholder.svg'">
        <div class="about-badge"><strong>5+</strong>Books Published</div>
      </div>
      <div class="about-text">
        <span class="tag"><i class="fas fa-feather"></i> Author &amp; Storyteller</span>
        <h1>Pulkit Khatri</h1>
        <p>I believe every story has the power to transport you — whether it's soothing a child to sleep with tales of moonlit forests, or keeping you up all night with a psychological thriller you can't put down.</p>
        <p>From the whimsical adventures of Tommy and Buttons to the mind-bending cases of Dr. Aryan Mehta, my writing spans the full spectrum of emotion and imagination. I write for readers who want to <em>feel</em> something.</p>
        <p>Based in India, I draw inspiration from everyday life, mythology, science, and the endless stories people carry with them. When I'm not writing, I'm reading, researching, or daydreaming about the next world to build.</p>
        <div class="author-stats">
          <div class="stat"><strong>5+</strong><span>Books Published</span></div>
          <div class="stat"><strong>5</strong><span>Genres</span></div>
          <div class="stat"><strong>1K+</strong><span>Readers</span></div>
          <div class="stat"><strong>4.8★</strong><span>Avg. Rating</span></div>
        </div>
        <div class="cta-btns" style="margin-top:1.5rem">
          <a href="<?= BASE ?>/releases" class="btn btn-gold"><i class="fas fa-book-open"></i> Browse Books</a>
          <a href="<?= BASE ?>/contact" class="btn btn-outline"><i class="fab fa-whatsapp"></i> Get in Touch</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- WRITING STYLE -->
<section class="section" style="background:var(--dark)">
  <div class="container">
    <p class="section-title">Writing <span>Genres</span></p>
    <div class="divider"></div>
    <div class="books-grid" style="grid-template-columns:repeat(auto-fill,minmax(220px,1fr))">
      <?php
      $genres = [
        ['icon'=>'moon','title'=>'Kids Bedtime Stories','desc'=>'Gentle, magical tales that wrap children in warmth and wonder before sleep.'],
        ['icon'=>'feather','title'=>'Fiction','desc'=>'Vivid worlds and complex characters exploring the full range of human experience.'],
        ['icon'=>'zap','title'=>'Thriller','desc'=>'High-stakes stories where danger lurks around every corner and tension never lets up.'],
        ['icon'=>'eye','title'=>'Psychological Thriller','desc'=>'Mind games, unreliable narrators, and twists that rewrite everything you thought you knew.'],
        ['icon'=>'heart','title'=>'Medical Thriller','desc'=>'The intersection of science, conspiracy, and survival — where lives hang in the balance.'],
      ];
      foreach ($genres as $g): ?>
      <div class="book-card" style="cursor:default">
        <div style="padding:2rem 1.5rem 1rem;text-align:center">
          <i class="fas fa-<?= $g['icon'] ?>" style="font-size:2.5rem;color:var(--gold);margin-bottom:1rem"></i>
          <h3 style="font-family:var(--font-head);color:var(--white);font-size:1.1rem;margin-bottom:.5rem"><?= $g['title'] ?></h3>
          <p style="color:var(--text-muted);font-size:.88rem"><?= $g['desc'] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- TIMELINE -->
<section class="section" style="background:var(--dark2)">
  <div class="container">
    <p class="section-title">My <span>Journey</span></p>
    <div class="divider"></div>
    <div class="timeline">
      <?php
      $milestones = [
        ['2022','The Beginning','Started writing short stories and sharing them with friends and family. The response was overwhelming.'],
        ['2023','First Manuscript','Completed the first full manuscript — a psychological thriller that became the foundation for The Shattered Mirror.'],
        ['2024','Going Digital','Published first ebooks on Google Play Books, reaching readers across India and beyond.'],
        ['2025','Kids Collection','Launched the Kids Bedtime Stories series with The Moonlit Forest — became the most-loved title.'],
        ['2026','Medical Thriller','Code Red: Pandemic released to rave reviews, establishing a new genre milestone.'],
        ['2026+','What\'s Next','New manuscripts in progress. Expanding into audio books and regional language editions.'],
      ];
      foreach ($milestones as $m): ?>
      <div class="timeline-item">
        <div class="timeline-year"><?= $m[0] ?></div>
        <div class="timeline-dot"></div>
        <div class="timeline-content">
          <h3><?= $m[1] ?></h3>
          <p><?= $m[2] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<button class="scroll-top" aria-label="Back to top"><i class="fas fa-chevron-up"></i></button>
<?php require 'includes/footer.php'; ?>
