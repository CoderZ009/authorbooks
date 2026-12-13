// ===== PRELOADER =====
window.addEventListener('load', () => {
  document.getElementById('preloader')?.classList.add('hide');
});
// safety: always hide after 2s
setTimeout(() => document.getElementById('preloader')?.classList.add('hide'), 2000);

// ===== HEADER SCROLL =====
const header = document.getElementById('siteHeader');
if (header) {
  window.addEventListener('scroll', () => {
    header.classList.toggle('scrolled', window.scrollY > 50);
    scrollTopBtn?.classList.toggle('show', window.scrollY > 400);
  }, { passive: true });
}

// ===== NAV TOGGLE =====
document.getElementById('navToggle')?.addEventListener('click', () => {
  document.getElementById('mainNav')?.classList.toggle('open');
});

// ===== SCROLL TO TOP =====
const scrollTopBtn = document.querySelector('.scroll-top');
scrollTopBtn?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

// ===== HERO SLIDER =====
(function initSlider() {
  const slides = document.querySelectorAll('.slide');
  const dots = document.querySelectorAll('.slider-dot');
  if (!slides.length) return;
  let cur = 0, timer;

  function goTo(n) {
    slides[cur].classList.remove('active');
    dots[cur]?.classList.remove('active');
    cur = (n + slides.length) % slides.length;
    slides[cur].classList.add('active');
    dots[cur]?.classList.add('active');
  }

  function applyMobileBg() {
    const isMobile = window.innerWidth < 768;
    slides.forEach(slide => {
      const bg = isMobile && slide.dataset.mobileBg ? slide.dataset.mobileBg : slide.dataset.desktopBg;
      slide.style.backgroundImage = `url('${bg}')`;
    });
  }

  // store original desktop bg, then apply responsive bg
  slides.forEach(slide => { slide.dataset.desktopBg = slide.style.backgroundImage.replace(/url\(['"]?|['"]?\)/g, ''); });
  applyMobileBg();
  window.addEventListener('resize', applyMobileBg, { passive: true });

  function autoPlay() { timer = setInterval(() => goTo(cur + 1), 5000); }

  document.querySelector('.slider-next')?.addEventListener('click', () => { clearInterval(timer); goTo(cur + 1); autoPlay(); });
  document.querySelector('.slider-prev')?.addEventListener('click', () => { clearInterval(timer); goTo(cur - 1); autoPlay(); });
  dots.forEach((d, i) => d.addEventListener('click', () => { clearInterval(timer); goTo(i); autoPlay(); }));

  slides[0]?.classList.add('active');
  dots[0]?.classList.add('active');
  autoPlay();
})();

// ===== CATEGORY SLIDER =====
(function initCatSlider() {
  const slider = document.querySelector('.cat-slider');
  if (!slider) return;
  document.querySelector('.cat-arrow-left')?.addEventListener('click', () => slider.scrollBy({ left: -220, behavior: 'smooth' }));
  document.querySelector('.cat-arrow-right')?.addEventListener('click', () => slider.scrollBy({ left: 220, behavior: 'smooth' }));
})();

// ===== BOOK FILTER (releases page) =====
document.querySelectorAll('.filter-btn').forEach(btn => {
  btn.addEventListener('click', function () {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    this.classList.add('active');
    const cat = this.dataset.cat;
    document.querySelectorAll('.book-card').forEach(card => {
      const show = cat === 'all' || card.dataset.cat === cat;
      card.style.display = show ? '' : 'none';
    });
  });
});

// ===== CONTACT FORM → WHATSAPP =====
document.getElementById('contactForm')?.addEventListener('submit', function (e) {
  e.preventDefault();
  const name = this.name.value.trim();
  const topic = this.topic.value.trim();
  const msg = this.message.value.trim();
  if (!name || !topic || !msg) return;
  const text = encodeURIComponent(`Hi Pulkit,\n\nName: ${name}\nTopic: ${topic}\n\n${msg}`);
  window.open(`https://wa.me/918901551059?text=${text}`, '_blank');
});

// ===== NEWSLETTER =====
document.getElementById('newsletterForm')?.addEventListener('submit', function(e) {
  e.preventDefault();
  const email = document.getElementById('newsletterEmail').value.trim();
  const name  = document.getElementById('newsletterName').value.trim();
  const msg = document.getElementById('newsletterMsg');
  fetch('/api/subscribe.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ email, name })
  })
  .then(r => r.json())
  .then(d => {
    msg.style.display = 'block';
    msg.style.color = d.ok ? '#1a1a00' : '#8b1a1a';
    msg.textContent = d.msg;
    if (d.ok) this.reset();
  });
});


// ===== SMOOTH REVEAL =====
const observer = new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); } });
}, { threshold: 0.1 });
document.querySelectorAll('.book-card, .review-card, .timeline-item, .stat').forEach(el => {
  el.style.opacity = '0';
  el.style.transform = 'translateY(20px)';
  el.style.transition = 'opacity .5s ease, transform .5s ease';
  observer.observe(el);
});
document.addEventListener('animationend', () => {});
// add visible class style
const style = document.createElement('style');
style.textContent = '.visible{opacity:1!important;transform:none!important}';
document.head.appendChild(style);
