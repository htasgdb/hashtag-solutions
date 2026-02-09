<?php
$page_title = 'The Only Business Partner You Need';
$page_description = 'Hashtag Solutions — 16 divisions across e-commerce, AI, marketing, logistics and more. From Cape Town to the world. The Only Business Partner You Need.';
$page_css = 'home';
$body_class = 'page-home';
include 'includes/head.php';
include 'includes/header.php';
?>

<!-- ══════════════════════════════════════════
     HERO SECTION
     ══════════════════════════════════════════ -->
<section class="hero" id="hero">
  <div class="hero__bg">
    <!-- PLACEHOLDER: Replace with hero-home.jpg or hero-video.mp4 -->
    <div class="img-placeholder" style="width:100%;height:100%;background:linear-gradient(135deg,#0A1628 0%,#132038 50%,#0A2A3E 100%);"></div>
  </div>
  <div class="hero__overlay"></div>

  <div class="hero__content">
    <span class="hero__tag">16 Divisions &bull; 3 Countries &bull; One Partner</span>
    <h1 class="hero__title">
      The Only Business Partner <span class="text-teal">You Need.</span>
    </h1>
    <p class="hero__subtitle">
      From e-commerce and AI to logistics, marketing, and creator services — we build, manage, and grow businesses across South Africa and beyond.
    </p>
    <div class="hero__actions">
      <a href="/pages/for-businesses.php" class="btn btn--primary btn--lg">For Businesses</a>
      <a href="/pages/for-creators.php" class="btn btn--secondary btn--lg">For Creators</a>
    </div>
  </div>

  <div class="hero__scroll">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M19 12l-7 7-7-7"/></svg>
  </div>
</section>

<!-- ══════════════════════════════════════════
     STATS BAR
     ══════════════════════════════════════════ -->
<section class="stats">
  <div class="container">
    <div class="stats__grid">
      <div data-animate="fade">
        <span class="stats__number" data-count="16" data-suffix="+">0</span>
        <span class="stats__label">Active Divisions</span>
      </div>
      <div data-animate="fade">
        <span class="stats__number" data-count="3">0</span>
        <span class="stats__label">Countries</span>
      </div>
      <div data-animate="fade">
        <span class="stats__number" data-count="35" data-suffix="+">0</span>
        <span class="stats__label">E-Commerce Operations</span>
      </div>
      <div data-animate="fade">
        <span class="stats__number" data-count="10" data-suffix="+">0</span>
        <span class="stats__label">Brands Managed</span>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════
     DIVISIONS OVERVIEW
     ══════════════════════════════════════════ -->
<section class="section" id="divisions">
  <div class="container">

    <div class="section-header" data-animate="fade">
      <span class="section-header__tag">Our Divisions</span>
      <h2 class="section-header__title">One Group. Sixteen Specialities.</h2>
      <p class="section-header__desc">Every division is a focused team of specialists. Together, they form a complete business infrastructure that handles everything from your first idea to your millionth sale.</p>
    </div>

    <div class="grid grid--4" id="divisionsGrid">

      <a href="/pages/divisions/ecommerce-development.php" class="division-card" data-animate="fade">
        <div class="division-card__icon">
          <!-- PLACEHOLDER: icon-ecommerce.svg -->
          <img src="/images/divisions/icon-ecommerce.svg" alt="" onerror="this.outerHTML='<span style=\'font-size:1.5rem;\'>🛒</span>'">
        </div>
        <h3 class="division-card__title">E-Commerce Development</h3>
        <p class="division-card__desc">Shopify stores built, managed, and scaled for SA businesses.</p>
      </a>

      <a href="/pages/divisions/ai-technology.php" class="division-card" data-animate="fade">
        <div class="division-card__icon">
          <img src="/images/divisions/icon-ai.svg" alt="" onerror="this.outerHTML='<span style=\'font-size:1.5rem;\'>🤖</span>'">
        </div>
        <h3 class="division-card__title">AI Technology</h3>
        <p class="division-card__desc">Custom AI solutions, automation, and intelligent business tools.</p>
      </a>

      <a href="/pages/divisions/security-solutions.php" class="division-card" data-animate="fade">
        <div class="division-card__icon">
          <img src="/images/divisions/icon-security.svg" alt="" onerror="this.outerHTML='<span style=\'font-size:1.5rem;\'>🛡️</span>'">
        </div>
        <h3 class="division-card__title">Security Solutions</h3>
        <p class="division-card__desc">Physical and digital security systems for businesses and homes.</p>
      </a>

      <a href="/pages/divisions/educational-technology.php" class="division-card" data-animate="fade">
        <div class="division-card__icon">
          <img src="/images/divisions/icon-education.svg" alt="" onerror="this.outerHTML='<span style=\'font-size:1.5rem;\'>🎓</span>'">
        </div>
        <h3 class="division-card__title">Educational Technology</h3>
        <p class="division-card__desc">E-learning platforms, LMS, and digital education tools.</p>
      </a>

      <a href="/pages/divisions/creator-services.php" class="division-card" data-animate="fade">
        <div class="division-card__icon">
          <img src="/images/divisions/icon-creators.svg" alt="" onerror="this.outerHTML='<span style=\'font-size:1.5rem;\'>📸</span>'">
        </div>
        <h3 class="division-card__title">Creator Services</h3>
        <p class="division-card__desc">Revenue-share partnerships for influencers and content creators.</p>
      </a>

      <a href="/pages/divisions/international-trade.php" class="division-card" data-animate="fade">
        <div class="division-card__icon">
          <img src="/images/divisions/icon-trade.svg" alt="" onerror="this.outerHTML='<span style=\'font-size:1.5rem;\'>🌍</span>'">
        </div>
        <h3 class="division-card__title">International Trade</h3>
        <p class="division-card__desc">Import/export, sourcing, and global supply chain management.</p>
      </a>

      <a href="/pages/divisions/warehouse-logistics.php" class="division-card" data-animate="fade">
        <div class="division-card__icon">
          <img src="/images/divisions/icon-warehouse.svg" alt="" onerror="this.outerHTML='<span style=\'font-size:1.5rem;\'>📦</span>'">
        </div>
        <h3 class="division-card__title">Warehouse & Logistics</h3>
        <p class="division-card__desc">3PL fulfillment, warehousing, and distribution operations.</p>
      </a>

      <a href="/pages/divisions/digilab.php" class="division-card" data-animate="fade">
        <div class="division-card__icon">
          <img src="/images/divisions/icon-digilab.svg" alt="" onerror="this.outerHTML='<span style=\'font-size:1.5rem;\'>📷</span>'">
        </div>
        <h3 class="division-card__title">Hashtag DigiLab</h3>
        <p class="division-card__desc">Product photography, cataloging, and digital asset creation.</p>
      </a>

      <a href="/pages/divisions/app-development.php" class="division-card" data-animate="fade">
        <div class="division-card__icon">
          <img src="/images/divisions/icon-apps.svg" alt="" onerror="this.outerHTML='<span style=\'font-size:1.5rem;\'>📱</span>'">
        </div>
        <h3 class="division-card__title">App Development</h3>
        <p class="division-card__desc">Mobile and web apps built for African markets.</p>
      </a>

      <a href="/pages/divisions/payment-solutions.php" class="division-card" data-animate="fade">
        <div class="division-card__icon">
          <img src="/images/divisions/icon-payments.svg" alt="" onerror="this.outerHTML='<span style=\'font-size:1.5rem;\'>💳</span>'">
        </div>
        <h3 class="division-card__title">Payment Solutions</h3>
        <p class="division-card__desc">Payment gateways, FinTech integrations, and checkout optimisation.</p>
      </a>

      <a href="/pages/divisions/data-analytics.php" class="division-card" data-animate="fade">
        <div class="division-card__icon">
          <img src="/images/divisions/icon-data.svg" alt="" onerror="this.outerHTML='<span style=\'font-size:1.5rem;\'>📊</span>'">
        </div>
        <h3 class="division-card__title">Data & Analytics</h3>
        <p class="division-card__desc">Business intelligence, reporting, and data-driven decisions.</p>
      </a>

      <a href="/pages/divisions/customer-service.php" class="division-card" data-animate="fade">
        <div class="division-card__icon">
          <img src="/images/divisions/icon-support.svg" alt="" onerror="this.outerHTML='<span style=\'font-size:1.5rem;\'>🎧</span>'">
        </div>
        <h3 class="division-card__title">Customer Service</h3>
        <p class="division-card__desc">Outsourced support, CX strategy, and omnichannel service.</p>
      </a>

      <a href="/pages/divisions/corporate-gifting.php" class="division-card" data-animate="fade">
        <div class="division-card__icon">
          <img src="/images/divisions/icon-gifting.svg" alt="" onerror="this.outerHTML='<span style=\'font-size:1.5rem;\'>🎁</span>'">
        </div>
        <h3 class="division-card__title">Corporate Gifting</h3>
        <p class="division-card__desc">234,000+ branded promotional products via Giftips SA.</p>
      </a>

      <a href="/pages/divisions/marketing-advertising.php" class="division-card" data-animate="fade">
        <div class="division-card__icon">
          <img src="/images/divisions/icon-marketing.svg" alt="" onerror="this.outerHTML='<span style=\'font-size:1.5rem;\'>📣</span>'">
        </div>
        <h3 class="division-card__title">Marketing & Advertising</h3>
        <p class="division-card__desc">Digital marketing, paid media, SEO, and brand strategy.</p>
      </a>

      <a href="/pages/divisions/business-systems.php" class="division-card" data-animate="fade">
        <div class="division-card__icon">
          <img src="/images/divisions/icon-systems.svg" alt="" onerror="this.outerHTML='<span style=\'font-size:1.5rem;\'>⚙️</span>'">
        </div>
        <h3 class="division-card__title">Business Systems</h3>
        <p class="division-card__desc">ERP, CRM, workflow automation, and operational infrastructure.</p>
      </a>

      <a href="/pages/divisions/consulting-strategy.php" class="division-card" data-animate="fade">
        <div class="division-card__icon">
          <img src="/images/divisions/icon-consulting.svg" alt="" onerror="this.outerHTML='<span style=\'font-size:1.5rem;\'>💡</span>'">
        </div>
        <h3 class="division-card__title">Consulting & Strategy</h3>
        <p class="division-card__desc">Business consulting, growth strategy, and advisory services.</p>
      </a>

    </div>

  </div>
</section>

<!-- ══════════════════════════════════════════
     FOR BUSINESSES
     ══════════════════════════════════════════ -->
<section class="section section--grey">
  <div class="container">
    <div class="split" data-animate="fade">
      <div class="split__content">
        <span class="split__tag">For Businesses</span>
        <h2 class="split__title">Build. Manage. Scale.</h2>
        <p class="split__text">Whether you're launching your first online store or scaling across borders, we handle the infrastructure so you can focus on what matters — your customers.</p>
        <ul class="split__list">
          <li>End-to-end e-commerce operations (Shopify, custom builds)</li>
          <li>AI-powered automation and business intelligence</li>
          <li>Warehousing, fulfillment, and logistics</li>
          <li>Marketing, advertising, and growth strategy</li>
        </ul>
        <a href="/pages/for-businesses.php" class="btn btn--primary">Explore Business Solutions</a>
      </div>
      <div class="split__image">
        <!-- PLACEHOLDER: hero-businesses.jpg -->
        <div class="img-placeholder" style="height:400px;border-radius:var(--radius-xl);">hero-businesses.jpg</div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════
     FOR CREATORS
     ══════════════════════════════════════════ -->
<section class="section">
  <div class="container">
    <div class="split split--reverse" data-animate="fade">
      <div class="split__content">
        <span class="split__tag">For Creators</span>
        <h2 class="split__title">Your Brand. Our Infrastructure.</h2>
        <p class="split__text">We don't charge monthly fees. We build your brand, launch your products, and only earn when you sell. Zero risk, maximum support.</p>
        <ul class="split__list">
          <li>Revenue-share model — no monthly fees, we earn when you sell</li>
          <li>Full product development and brand creation</li>
          <li>Shopify store, content strategy, and social media</li>
          <li>Proven track record — WAIY x Daiy Abrahams, Wags Store x Tasneem</li>
        </ul>
        <a href="/pages/for-creators.php" class="btn btn--primary">Explore Creator Services</a>
      </div>
      <div class="split__image">
        <!-- PLACEHOLDER: hero-creators.jpg -->
        <div class="img-placeholder" style="height:400px;border-radius:var(--radius-xl);">hero-creators.jpg</div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════
     CASE STUDIES
     ══════════════════════════════════════════ -->
<section class="section section--grey">
  <div class="container">

    <div class="section-header" data-animate="fade">
      <span class="section-header__tag">Case Studies</span>
      <h2 class="section-header__title">Real Results. Real Businesses.</h2>
      <p class="section-header__desc">See how we've transformed businesses from local operations to thriving digital enterprises.</p>
    </div>

    <div class="grid grid--3">

      <a href="/pages/case-studies.php#jk-electronics" class="case-card" data-animate="fade">
        <div class="case-card__image">
          <!-- PLACEHOLDER: cs-jk-electronics.jpg -->
          <div class="img-placeholder" style="height:100%;">cs-jk-electronics.jpg</div>
        </div>
        <div class="case-card__content">
          <span class="case-card__client">J&K Electronics</span>
          <h3 class="case-card__title">From 4 Physical Stores to a Digital Empire</h3>
          <p class="case-card__desc">Digitised 1,000+ products from zero digital assets using our DigiLab system. Built a Makro-inspired Shopify store with mega-menu navigation.</p>
        </div>
      </a>

      <a href="/pages/case-studies.php#waiy" class="case-card" data-animate="fade">
        <div class="case-card__image">
          <!-- PLACEHOLDER: cs-waiy.jpg -->
          <div class="img-placeholder" style="height:100%;">cs-waiy.jpg</div>
        </div>
        <div class="case-card__content">
          <span class="case-card__client">WAIY x Daiy Abrahams</span>
          <h3 class="case-card__title">Creator Brand — Built from Scratch</h3>
          <p class="case-card__desc">Partnered with Cape Town's viral TikTok creator (243K followers) to launch a lifestyle brand. Revenue-share model, zero creator investment.</p>
        </div>
      </a>

      <a href="/pages/case-studies.php#giftips" class="case-card" data-animate="fade">
        <div class="case-card__image">
          <!-- PLACEHOLDER: cs-giftips.jpg -->
          <div class="img-placeholder" style="height:100%;">cs-giftips.jpg</div>
        </div>
        <div class="case-card__content">
          <span class="case-card__client">Giftips SA</span>
          <h3 class="case-card__title">234,000+ Products. One Platform.</h3>
          <p class="case-card__desc">Transformed a local gifting company into a B2B powerhouse with access to 234,000+ brandable products and 8 branding methods.</p>
        </div>
      </a>

    </div>

    <div class="text-center mt-8" data-animate="fade">
      <a href="/pages/case-studies.php" class="btn btn--outline">View All Case Studies</a>
    </div>

  </div>
</section>

<!-- ══════════════════════════════════════════
     INTERNATIONAL
     ══════════════════════════════════════════ -->
<section class="section">
  <div class="container">

    <div class="section-header" data-animate="fade">
      <span class="section-header__tag">Global Presence</span>
      <h2 class="section-header__title">Cape Town to the World.</h2>
      <p class="section-header__desc">Headquartered in South Africa with active operations in Australia and Vietnam.</p>
    </div>

    <div class="grid grid--3">
      <div class="division-card" data-animate="fade" style="text-align:center;">
        <!-- PLACEHOLDER: location-capetown.jpg -->
        <div class="img-placeholder" style="height:180px;margin-bottom:var(--space-4);border-radius:var(--radius-md);">location-capetown.jpg</div>
        <h3 class="division-card__title">South Africa</h3>
        <p class="division-card__desc">Cape Town HQ + Durban operations. 35+ e-commerce brands managed.</p>
      </div>
      <div class="division-card" data-animate="fade" style="text-align:center;">
        <!-- PLACEHOLDER: location-australia.jpg -->
        <div class="img-placeholder" style="height:180px;margin-bottom:var(--space-4);border-radius:var(--radius-md);">location-australia.jpg</div>
        <h3 class="division-card__title">Australia</h3>
        <p class="division-card__desc">APAC expansion. Market entry, sourcing, and distribution partnerships.</p>
      </div>
      <div class="division-card" data-animate="fade" style="text-align:center;">
        <!-- PLACEHOLDER: location-vietnam.jpg -->
        <div class="img-placeholder" style="height:180px;margin-bottom:var(--space-4);border-radius:var(--radius-md);">location-vietnam.jpg</div>
        <h3 class="division-card__title">Vietnam</h3>
        <p class="division-card__desc">Manufacturing partnerships, sourcing, and South-East Asian trade routes.</p>
      </div>
    </div>

  </div>
</section>

<!-- ══════════════════════════════════════════
     TESTIMONIALS
     ══════════════════════════════════════════ -->
<section class="section section--dark">
  <div class="container">

    <div class="section-header" data-animate="fade">
      <span class="section-header__tag">Testimonials</span>
      <h2 class="section-header__title">What Our Partners Say</h2>
    </div>

    <div class="grid grid--3">

      <div class="testimonial" data-animate="fade">
        <p class="testimonial__quote">Hashtag took our 4 physical stores and built an entire digital operation from scratch. The DigiLab system alone changed everything — we went from zero online products to over 1,000 in months.</p>
        <div class="testimonial__author">
          <div class="testimonial__avatar"></div>
          <div>
            <span class="testimonial__name">J&K Electronics</span>
            <span class="testimonial__role">Cape Town, South Africa</span>
          </div>
        </div>
      </div>

      <div class="testimonial" data-animate="fade">
        <p class="testimonial__quote">They didn't ask me for a single rand upfront. They built my brand, launched my products, and we split the revenue. There's no other WAIY.</p>
        <div class="testimonial__author">
          <div class="testimonial__avatar"></div>
          <div>
            <span class="testimonial__name">Daiy Abrahams</span>
            <span class="testimonial__role">Creator, WAIY</span>
          </div>
        </div>
      </div>

      <div class="testimonial" data-animate="fade">
        <p class="testimonial__quote">Having one partner that handles our website, marketing, gifting operations, and logistics means we can focus on growing our client base instead of managing vendors.</p>
        <div class="testimonial__author">
          <div class="testimonial__avatar"></div>
          <div>
            <span class="testimonial__name">Giftips SA</span>
            <span class="testimonial__role">Cape Town, South Africa</span>
          </div>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- ══════════════════════════════════════════
     CTA BANNER
     ══════════════════════════════════════════ -->
<section class="section">
  <div class="container">
    <div class="cta-banner" data-animate="scale">
      <h2 class="cta-banner__title">Ready to Transform Your Business?</h2>
      <p class="cta-banner__text">Let's talk about what Hashtag Solutions can build for you. No pitch decks. No fluff. Just results.</p>
      <div class="cta-banner__actions">
        <a href="/pages/contact.php" class="btn btn--primary btn--lg">Get in Touch</a>
        <a href="https://wa.me/27639677470" class="btn btn--secondary btn--lg" target="_blank" rel="noopener">WhatsApp Us</a>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════
     NEWS / BLOG PREVIEW
     ══════════════════════════════════════════ -->
<section class="section section--grey">
  <div class="container">

    <div class="section-header" data-animate="fade">
      <span class="section-header__tag">News & Insights</span>
      <h2 class="section-header__title">Latest from Hashtag</h2>
    </div>

    <div class="grid grid--3">

      <a href="#" class="blog-card" data-animate="fade">
        <div class="blog-card__image">
          <!-- PLACEHOLDER: blog-ecommerce-sa.jpg -->
          <div class="img-placeholder" style="height:100%;">blog-ecommerce-sa.jpg</div>
        </div>
        <div class="blog-card__content">
          <span class="blog-card__date">February 2026</span>
          <h3 class="blog-card__title">The State of E-Commerce in South Africa: 2026 Report</h3>
          <p class="blog-card__excerpt">PayFast, Shopify, and the growing shift to digital retail — what SA businesses need to know.</p>
        </div>
      </a>

      <a href="#" class="blog-card" data-animate="fade">
        <div class="blog-card__image">
          <!-- PLACEHOLDER: blog-creator-economy.jpg -->
          <div class="img-placeholder" style="height:100%;">blog-creator-economy.jpg</div>
        </div>
        <div class="blog-card__content">
          <span class="blog-card__date">February 2026</span>
          <h3 class="blog-card__title">How We Built a Creator Brand with Zero Upfront Investment</h3>
          <p class="blog-card__excerpt">The WAIY x Daiy Abrahams story — and why revenue-share is the future for SA creators.</p>
        </div>
      </a>

      <a href="#" class="blog-card" data-animate="fade">
        <div class="blog-card__image">
          <!-- PLACEHOLDER: blog-ai-trends.jpg -->
          <div class="img-placeholder" style="height:100%;">blog-ai-trends.jpg</div>
        </div>
        <div class="blog-card__content">
          <span class="blog-card__date">January 2026</span>
          <h3 class="blog-card__title">AI in Business: What Small Companies Can Actually Use Today</h3>
          <p class="blog-card__excerpt">Forget the hype — here's what AI tools are actually useful for SA SMEs right now.</p>
        </div>
      </a>

    </div>

    <div class="text-center mt-8" data-animate="fade">
      <a href="/pages/news.php" class="btn btn--outline">All News & Insights</a>
    </div>

  </div>
</section>

<!-- ══════════════════════════════════════════
     NEWSLETTER
     ══════════════════════════════════════════ -->
<section class="section section--dark">
  <div class="container">
    <div class="text-center" style="max-width:600px;margin:0 auto;" data-animate="fade">
      <h2 style="color:var(--color-white);margin-bottom:var(--space-4);">Stay in the Loop</h2>
      <p style="color:var(--color-grey-300);margin-bottom:var(--space-6);">Business insights, product launches, and SA market intelligence. No spam. Unsubscribe anytime.</p>
      <form action="#" method="POST" style="display:flex;gap:var(--space-3);max-width:480px;margin:0 auto;">
        <input type="email" name="email" placeholder="Enter your email" required class="form-input" style="flex:1;">
        <button type="submit" class="btn btn--primary">Subscribe</button>
      </form>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
