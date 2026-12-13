<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="<?= BASE ?>/" class="logo">
                    <img src="<?= BASE ?>/assets/images/icon.png" alt="PK" style="width:52px;height:52px;border-radius:var(--radius);object-fit:cover">
                    <span class="logo-text">Pulkit<br><em>Khatri</em></span>
                </a>
                <p>Crafting stories that ignite imagination — from whimsical bedtime tales to gripping thrillers.</p>
            </div>
            <div class="footer-links">
                <h4>Quick Links</h4>
                <a href="<?= BASE ?>/">Home</a>
                <a href="<?= BASE ?>/about">About Author</a>
                <a href="<?= BASE ?>/releases">All Books</a>
                <a href="<?= BASE ?>/contact">Contact</a>
            </div>
            <div class="footer-links">
                <h4>Categories</h4>
                <?php foreach(getCategories() as $cat): ?>
                <a href="<?= BASE ?>/releases?cat=<?= e($cat['slug']) ?>"><?= e($cat['name']) ?></a>
                <?php endforeach; ?>
            </div>
            <div class="footer-contact">
                <h4>Get in Touch</h4>
                <p><i class="fab fa-whatsapp"></i> <a href="https://wa.me/918901551059">+91 89015 51059</a></p>
                <p>Questions about books, collaborations, or just want to say hi — I'd love to hear from you.</p>
                <a href="<?= BASE ?>/contact" class="btn btn-outline-white mt-1">Send a Message</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> Pulkit Khatri. All rights reserved.</p>
            <p>Designed with <i class="fas fa-heart" style="color:#e74c3c"></i> for storytelling</p>
        </div>
    </div>
</footer>
<script src="<?= BASE ?>/assets/js/main.js?v=<?= filemtime(__DIR__.'/../assets/js/main.js') ?>"></script>
<script>
(function(){
  var n=new Date(),ts=n.getFullYear()+'-'+String(n.getMonth()+1).padStart(2,'0')+'-'+String(n.getDate()).padStart(2,'0')+' '+String(n.getHours()).padStart(2,'0')+':'+String(n.getMinutes()).padStart(2,'0')+':'+String(n.getSeconds()).padStart(2,'0');
  fetch('/api/track.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({page:location.pathname,ts:ts})});
})();
</script>
</body>
</html>
