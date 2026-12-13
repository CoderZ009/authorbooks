<?php
$pageTitle    = 'Contact Pulkit Khatri — Author | Book Inquiries & Collaborations';
$metaDesc     = 'Contact Pulkit Khatri via WhatsApp for book inquiries, collaborations, media requests or just to say hello. Based in India.';
$metaKeywords = 'contact Pulkit Khatri, book inquiry, author collaboration India, WhatsApp author contact';
$schemaJson   = json_encode([
  '@context'  => 'https://schema.org',
  '@type'     => 'ContactPage',
  'name'      => 'Contact Pulkit Khatri',
  'url'       => 'https://authorbooks.gt.tc/contact',
  'mainEntity'=> [
    '@type'   => 'Person',
    'name'    => 'Pulkit Khatri',
    'telephone' => '+918901551059',
    'contactType' => 'Author Inquiries',
  ],
]);
require_once 'includes/functions.php';
trackPageVisit('/contact');
?>
<?php require 'includes/header.php'; ?>

<section class="contact-hero">
  <div class="container">
    <p class="section-title">Get in <span>Touch</span></p>
    <p class="section-sub">Have a question, collaboration idea, or just want to say hello? I'd love to hear from you.</p>
  </div>
</section>

<section class="section page-top" style="padding-top:2rem">
  <div class="container">
    <div class="contact-grid">

      <!-- CONTACT INFO -->
      <div class="contact-info">
        <h3>Let's Talk</h3>
        <p>The best way to reach me is via WhatsApp. Fill out the form and I'll personally reply as soon as possible.</p>

        <div class="contact-item">
          <div class="contact-icon"><i class="fab fa-whatsapp"></i></div>
          <div>
            <h4>WhatsApp</h4>
            <p><a href="https://wa.me/918901551059" target="_blank">+91 89015 51059</a></p>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon"><i class="fab fa-google-play"></i></div>
          <div>
            <h4>Books on Google Play</h4>
            <p><a href="https://play.google.com/store/books" target="_blank">play.google.com</a></p>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
          <div>
            <h4>Based In</h4>
            <p>India</p>
          </div>
        </div>

        <div style="margin-top:2rem"></div>
      </div>

      <!-- FORM -->
      <div class="contact-form">
        <h3 style="font-family:var(--font-head);color:var(--white);margin-bottom:1.5rem;font-size:1.3rem">
          Send a Message via <span style="color:#25d366">WhatsApp</span>
        </h3>
        <form id="contactForm">
          <div class="form-row">
            <div class="form-group">
              <label for="cname">Your Name *</label>
              <input type="text" id="cname" name="name" placeholder="Enter your name" required>
            </div>
            <div class="form-group">
              <label for="ctopic">Topic *</label>
              <select id="ctopic" name="topic" required>
                <option value="">Select a topic</option>
                <option>Book Inquiry</option>
                <option>Collaboration</option>
                <option>Review / Feedback</option>
                <option>Media / Press</option>
                <option>Just Saying Hello</option>
                <option>Other</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label for="cmessage">Message *</label>
            <textarea id="cmessage" name="message" rows="5" placeholder="Write your message here..." required></textarea>
          </div>
          <button type="submit" class="btn btn-whatsapp" style="width:100%;justify-content:center;font-size:1rem;padding:.9rem">
            <i class="fab fa-whatsapp"></i> Send via WhatsApp
          </button>
          <p style="color:var(--text-muted);font-size:.78rem;text-align:center;margin-top:.75rem">
            This will open WhatsApp with your message pre-filled.
          </p>
        </form>
      </div>
    </div>
  </div>
</section>

<button class="scroll-top" aria-label="Back to top"><i class="fas fa-chevron-up"></i></button>
<?php require 'includes/footer.php'; ?>
