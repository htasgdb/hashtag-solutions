<?php
$page_title = 'News & Insights';
$page_description = 'Business insights, e-commerce trends, AI updates, and creator economy news from Hashtag Global Group.';
$body_class = 'page-news';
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
    <span class="hero__tag">News & Insights</span>
    <h1 class="hero__title">Latest from <span class="text-teal">Hashtag.</span></h1>
    <p class="hero__subtitle">Business insights, product launches, and SA market intelligence.</p>
  </div>
</section>

<!-- Blog Grid -->
<section class="section">
  <div class="container">
    <div class="grid grid--3">

      <a href="#" class="blog-card" data-animate="fade">
        <div class="blog-card__image">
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
          <div class="img-placeholder" style="height:100%;">blog-ai-trends.jpg</div>
        </div>
        <div class="blog-card__content">
          <span class="blog-card__date">January 2026</span>
          <h3 class="blog-card__title">AI in Business: What Small Companies Can Actually Use Today</h3>
          <p class="blog-card__excerpt">Forget the hype — here's what AI tools are actually useful for SA SMEs right now.</p>
        </div>
      </a>

    </div>

    <div class="text-center mt-12" data-animate="fade">
      <p class="text-muted">More articles coming soon. Subscribe to be notified.</p>
    </div>
  </div>
</section>

<?php include '../includes/footer.php'; ?>
