<?php
$page_title = 'Contact Us';
$page_description = 'Get in touch with Hashtag Global Group. Business enquiries, creator partnerships, and service requests. WhatsApp, email, or call us.';
$body_class = 'page-contact';
include '../includes/head.php';
include '../includes/header.php';
?>

<!-- Hero -->
<section class="hero hero--short">
  <div class="hero__bg">
    <div class="img-placeholder" style="width:100%;height:100%;background:linear-gradient(135deg,#0A1628 0%,#132038 100%);"></div>
  </div>
  <div class="hero__overlay"></div>
  <div class="hero__content" style="padding-top:var(--space-24);">
    <span class="hero__tag">Get in Touch</span>
    <h1 class="hero__title">Let's Build Something <span class="text-teal">Together.</span></h1>
    <p class="hero__subtitle">Whether it's a quick question or a full business partnership — we're one message away.</p>
  </div>
</section>

<!-- Contact Methods -->
<section class="section">
  <div class="container">
    <div class="grid grid--3" style="margin-bottom:var(--space-16);">

      <div class="division-card" data-animate="fade" style="text-align:center;">
        <div style="font-size:2rem;margin-bottom:var(--space-4);">💬</div>
        <h3 class="division-card__title">WhatsApp (Fastest)</h3>
        <p class="division-card__desc">+27 63 967 7470<br>Most enquiries answered within 1 hour.</p>
        <a href="https://wa.me/27639677470" class="btn btn--primary btn--sm mt-4" target="_blank" rel="noopener">Open WhatsApp</a>
      </div>

      <div class="division-card" data-animate="fade" style="text-align:center;">
        <div style="font-size:2rem;margin-bottom:var(--space-4);">📧</div>
        <h3 class="division-card__title">Email</h3>
        <p class="division-card__desc">hashil@htasg.co.za<br>info@hashtag.solutions</p>
        <a href="mailto:hashil@htasg.co.za" class="btn btn--outline btn--sm mt-4">Send Email</a>
      </div>

      <div class="division-card" data-animate="fade" style="text-align:center;">
        <div style="font-size:2rem;margin-bottom:var(--space-4);">📞</div>
        <h3 class="division-card__title">Phone</h3>
        <p class="division-card__desc">+27 63 967 7470<br>Mon–Fri 8am–6pm SAST</p>
        <a href="tel:+27639677470" class="btn btn--outline btn--sm mt-4">Call Us</a>
      </div>

    </div>

    <!-- Contact Form -->
    <div class="split" data-animate="fade">
      <div class="split__content">
        <h2 class="split__title mb-6">Send Us a Message</h2>
        <form action="#" method="POST">
          <div class="grid grid--2">
            <div class="form-group">
              <label class="form-label" for="name">Name *</label>
              <input type="text" id="name" name="name" required class="form-input" placeholder="Your full name">
            </div>
            <div class="form-group">
              <label class="form-label" for="email">Email *</label>
              <input type="email" id="email" name="email" required class="form-input" placeholder="you@company.com">
            </div>
          </div>
          <div class="grid grid--2">
            <div class="form-group">
              <label class="form-label" for="phone">Phone / WhatsApp</label>
              <input type="tel" id="phone" name="phone" class="form-input" placeholder="+27...">
            </div>
            <div class="form-group">
              <label class="form-label" for="company">Company (optional)</label>
              <input type="text" id="company" name="company" class="form-input" placeholder="Your company name">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label" for="enquiry_type">Enquiry Type *</label>
            <select id="enquiry_type" name="enquiry_type" required class="form-select">
              <option value="">Select an option</option>
              <option value="business">Business Partnership</option>
              <option value="service">Service Enquiry</option>
              <option value="creator">Creator Partnership</option>
              <option value="media">Media / Press</option>
              <option value="careers">Careers</option>
              <option value="general">General</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="message">Message *</label>
            <textarea id="message" name="message" required class="form-textarea" placeholder="Tell us about your project or enquiry..."></textarea>
          </div>
          <button type="submit" class="btn btn--primary btn--lg">Send Message</button>
        </form>
      </div>

      <div>
        <h3 class="mb-6">Our Locations</h3>

        <div style="margin-bottom:var(--space-6);">
          <h4 style="color:var(--color-teal);margin-bottom:var(--space-2);">Cape Town — Headquarters</h4>
          <p class="text-sm text-muted">Cape Town, Western Cape, South Africa</p>
        </div>

        <div style="margin-bottom:var(--space-6);">
          <h4 style="color:var(--color-teal);margin-bottom:var(--space-2);">Durban</h4>
          <p class="text-sm text-muted">Durban, KwaZulu-Natal, South Africa</p>
        </div>

        <div style="margin-bottom:var(--space-6);">
          <h4 style="color:var(--color-teal);margin-bottom:var(--space-2);">Australia</h4>
          <p class="text-sm text-muted">APAC Operations</p>
        </div>

        <div style="margin-bottom:var(--space-6);">
          <h4 style="color:var(--color-teal);margin-bottom:var(--space-2);">Vietnam</h4>
          <p class="text-sm text-muted">Manufacturing & Trade Operations</p>
        </div>

        <!-- Map placeholder -->
        <div class="img-placeholder" style="height:250px;border-radius:var(--radius-lg);">Google Map Embed — Cape Town HQ</div>
      </div>
    </div>
  </div>
</section>

<?php include '../includes/footer.php'; ?>
