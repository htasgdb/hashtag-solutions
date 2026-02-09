<?php
$page_title = 'For Businesses';
$page_description = 'Launch, operate, and scale your business with Hashtag Global Group. Custom solutions using our 16 divisions. No bloated packages — just what you need.';
$body_class = 'page-businesses';
include '../includes/head.php';
include '../includes/header.php';
?>

<!-- Hero -->
<section class="hero hero--short">
  <div class="hero__bg">
    <div class="img-placeholder" style="width:100%;height:100%;background:linear-gradient(135deg,#0A1628 0%,#0A2A3E 100%);"></div>
  </div>
  <div class="hero__overlay"></div>
  <div class="hero__content" style="padding-top:var(--space-24);">
    <span class="hero__tag">For Businesses</span>
    <h1 class="hero__title">Your Business. <span class="text-teal">Supercharged.</span></h1>
    <p class="hero__subtitle">Whether you're launching from scratch or scaling an existing operation — we become the infrastructure you didn't know you needed.</p>
    <div class="hero__actions">
      <a href="#enquiry" class="btn btn--primary btn--lg">Get a Custom Proposal</a>
      <a href="https://wa.me/27639677470" class="btn btn--secondary btn--lg" target="_blank" rel="noopener">WhatsApp Us</a>
    </div>
  </div>
</section>

<!-- Who We Work With -->
<section class="section">
  <div class="container">
    <div class="section-header" data-animate="fade">
      <span class="section-header__tag">Who We Work With</span>
      <h2 class="section-header__title">Every Stage. Every Size.</h2>
    </div>

    <div class="grid grid--3">
      <div class="division-card" data-animate="fade">
        <h3 class="division-card__title">Startups & New Launches</h3>
        <p class="division-card__desc">You have the idea and the product. We provide everything else — the store, the systems, the logistics, the marketing, and the support team.</p>
      </div>
      <div class="division-card" data-animate="fade">
        <h3 class="division-card__title">Established Retailers Going Online</h3>
        <p class="division-card__desc">You've been trading for years in a physical store. We digitise your entire operation — product catalog, online store, payments, shipping, and customer service.</p>
      </div>
      <div class="division-card" data-animate="fade">
        <h3 class="division-card__title">E-Commerce Brands Scaling Up</h3>
        <p class="division-card__desc">You've got a store but it's not growing fast enough. We optimise, automate, and expand — from conversion rate optimisation to multi-channel selling.</p>
      </div>
      <div class="division-card" data-animate="fade">
        <h3 class="division-card__title">B2B and Wholesale</h3>
        <p class="division-card__desc">You need trade accounts, bulk pricing, tax invoices, and a professional online presence. We build B2B-ready platforms.</p>
      </div>
      <div class="division-card" data-animate="fade">
        <h3 class="division-card__title">Creators & Influencers</h3>
        <p class="division-card__desc">You have the audience. We provide the store, the products, the fulfilment, and the support. You create content. We handle the rest.</p>
      </div>
    </div>
  </div>
</section>

<!-- Our Model -->
<section class="section section--dark">
  <div class="container">
    <div class="split" data-animate="fade">
      <div class="split__content">
        <span class="split__tag" style="color:var(--color-gold);">Our Model</span>
        <h2 class="split__title" style="color:var(--color-white);">No Retainers. No Bloated Packages.</h2>
        <p style="color:var(--color-grey-300);">We don't believe in charging you R15,000/month for a "social media package" that produces 12 Canva posts. We build custom solutions using only the divisions your business actually needs.</p>
        <p style="color:var(--color-grey-300);">Some clients use 3 divisions. Some use 12. The scope is designed around your business — not our revenue targets.</p>
      </div>
      <div>
        <div style="background:rgba(255,255,255,0.05);padding:var(--space-6);border-radius:var(--radius-lg);border:1px solid rgba(255,255,255,0.1);">
          <h4 style="color:var(--color-white);margin-bottom:var(--space-4);">Pricing Models</h4>
          <ul class="split__list" style="margin-bottom:0;">
            <li style="color:var(--color-grey-300);"><strong style="color:var(--color-white);">Project-based</strong> — once-off builds, launches, campaigns</li>
            <li style="color:var(--color-grey-300);"><strong style="color:var(--color-white);">Revenue-share</strong> — we earn when you earn (popular with creators and startups)</li>
            <li style="color:var(--color-grey-300);"><strong style="color:var(--color-white);">Retainer</strong> — ongoing operational management at agreed monthly rate</li>
            <li style="color:var(--color-grey-300);"><strong style="color:var(--color-white);">Hybrid</strong> — project setup fee + ongoing operational fee</li>
          </ul>
        </div>
        <p class="text-sm mt-4" style="color:var(--color-grey-400);">All pricing is discussed transparently. No hidden costs. No surprise invoices.</p>
      </div>
    </div>
  </div>
</section>

<!-- Enquiry Form -->
<section class="section" id="enquiry">
  <div class="container container--narrow">
    <div class="section-header" data-animate="fade">
      <span class="section-header__tag">Get Started</span>
      <h2 class="section-header__title">Business Enquiry</h2>
      <p class="section-header__desc">Tell us about your business and we'll put together a custom proposal.</p>
    </div>

    <form action="#" method="POST" data-animate="fade">
      <div class="grid grid--2">
        <div class="form-group">
          <label class="form-label" for="biz_name">Your Name *</label>
          <input type="text" id="biz_name" name="name" required class="form-input">
        </div>
        <div class="form-group">
          <label class="form-label" for="biz_email">Email *</label>
          <input type="email" id="biz_email" name="email" required class="form-input">
        </div>
      </div>
      <div class="grid grid--2">
        <div class="form-group">
          <label class="form-label" for="biz_phone">Phone / WhatsApp *</label>
          <input type="tel" id="biz_phone" name="phone" required class="form-input">
        </div>
        <div class="form-group">
          <label class="form-label" for="biz_company">Business Name</label>
          <input type="text" id="biz_company" name="company" class="form-input">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label" for="biz_type">Business Type *</label>
        <select id="biz_type" name="business_type" required class="form-select">
          <option value="">Select your business type</option>
          <option value="startup">Startup / New Launch</option>
          <option value="retail">Existing Retail</option>
          <option value="ecommerce">E-Commerce Brand</option>
          <option value="b2b">B2B / Wholesale</option>
          <option value="creator">Creator / Influencer</option>
          <option value="corporate">Corporate</option>
          <option value="other">Other</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">What do you need help with? *</label>
        <div class="grid grid--2" style="gap:var(--space-2);">
          <label style="display:flex;align-items:center;gap:var(--space-2);font-size:var(--text-sm);color:var(--color-grey-600);"><input type="checkbox" name="services[]" value="ecommerce"> E-Commerce Store</label>
          <label style="display:flex;align-items:center;gap:var(--space-2);font-size:var(--text-sm);color:var(--color-grey-600);"><input type="checkbox" name="services[]" value="photography"> Product Photography</label>
          <label style="display:flex;align-items:center;gap:var(--space-2);font-size:var(--text-sm);color:var(--color-grey-600);"><input type="checkbox" name="services[]" value="marketing"> Marketing</label>
          <label style="display:flex;align-items:center;gap:var(--space-2);font-size:var(--text-sm);color:var(--color-grey-600);"><input type="checkbox" name="services[]" value="support"> Customer Service</label>
          <label style="display:flex;align-items:center;gap:var(--space-2);font-size:var(--text-sm);color:var(--color-grey-600);"><input type="checkbox" name="services[]" value="logistics"> Logistics / Fulfilment</label>
          <label style="display:flex;align-items:center;gap:var(--space-2);font-size:var(--text-sm);color:var(--color-grey-600);"><input type="checkbox" name="services[]" value="ai"> AI / Technology</label>
          <label style="display:flex;align-items:center;gap:var(--space-2);font-size:var(--text-sm);color:var(--color-grey-600);"><input type="checkbox" name="services[]" value="security"> Security</label>
          <label style="display:flex;align-items:center;gap:var(--space-2);font-size:var(--text-sm);color:var(--color-grey-600);"><input type="checkbox" name="services[]" value="gifting"> Branding / Gifting</label>
          <label style="display:flex;align-items:center;gap:var(--space-2);font-size:var(--text-sm);color:var(--color-grey-600);"><input type="checkbox" name="services[]" value="strategy"> Business Strategy</label>
          <label style="display:flex;align-items:center;gap:var(--space-2);font-size:var(--text-sm);color:var(--color-grey-600);"><input type="checkbox" name="services[]" value="other"> Other</label>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label" for="biz_about">Tell us more about your business *</label>
        <textarea id="biz_about" name="about" required class="form-textarea" placeholder="What does your business do? What challenges are you facing?"></textarea>
      </div>
      <div class="grid grid--2">
        <div class="form-group">
          <label class="form-label" for="biz_budget">Budget Range</label>
          <select id="biz_budget" name="budget" class="form-select">
            <option value="">Select budget range</option>
            <option value="under10k">Under R10,000</option>
            <option value="10k-50k">R10,000 – R50,000</option>
            <option value="50k-100k">R50,000 – R100,000</option>
            <option value="100k+">R100,000+</option>
            <option value="unsure">Not sure yet</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label" for="biz_source">How did you hear about us?</label>
          <select id="biz_source" name="source" class="form-select">
            <option value="">Select an option</option>
            <option value="google">Google</option>
            <option value="instagram">Instagram</option>
            <option value="tiktok">TikTok</option>
            <option value="linkedin">LinkedIn</option>
            <option value="referral">Referral</option>
            <option value="whatsapp">WhatsApp</option>
            <option value="marketplace">Hashtag Marketplace</option>
            <option value="other">Other</option>
          </select>
        </div>
      </div>
      <button type="submit" class="btn btn--primary btn--lg">Get Started</button>
    </form>
  </div>
</section>

<?php include '../includes/footer.php'; ?>
