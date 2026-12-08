<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/includes/header.php';
?>
<main>
  <section class="hero">
    <div>
      <span class="eyebrow">Soho &bull; Chelsea &bull; Shoreditch</span>
      <h1>Modern nail artistry, <em>tailored</em> in London.</h1>
      <p>From Japanese BIAB builder overlays and clean cuticle care to hand-painted chrome and micro-French extensions, build your bespoke appointment below.</p>
      <div class="hero-cta">
        <a href="#treatments" class="btn-primary">Explore Price Menu</a>
        <a href="lookbook.php" class="btn-outline">Browse Nail Lookbook</a>
      </div>
      <div class="hero-meta">
        <div>
          <strong>4.9 &#9733;</strong>
          <span>2,400+ London Reviews</span>
        </div>
        <div>
          <strong>100% HEMA-Free</strong>
          <span>Japanese &amp; Korean Gels</span>
        </div>
        <div>
          <strong>3 Studios</strong>
          <span>Central &amp; East London</span>
        </div>
      </div>
    </div>
    <div class="hero-visual">
      <img
        src="https://images.unsplash.com/photo-1604654894610-df63bc536371?auto=format&fit=crop&w=900&q=80"
        alt="Luxury glossy almond manicure at Awe London"
        data-fallback="Glazed Almond Manicure"
      />
    </div>
  </section>

  <section id="treatments">
    <div class="section-header">
      <span class="eyebrow">Transparent GBP Pricing</span>
      <h2>Treatment Menu</h2>
      <p>Filter by category and add treatments to your personal estimate to calculate total cost and studio duration.</p>
    </div>

    <div class="filter-bar" id="menuFilters">
      <button class="filter-btn active" data-filter="all" type="button">All Treatments</button>
      <button class="filter-btn" data-filter="manicure" type="button">Manicures &amp; BIAB</button>
      <button class="filter-btn" data-filter="extensions" type="button">Gel-X &amp; Acrylics</button>
      <button class="filter-btn" data-filter="pedicure" type="button">Luxury Pedicures</button>
      <button class="filter-btn" data-filter="nailart" type="button">Nail Art &amp; Add-Ons</button>
    </div>

    <div class="menu-grid" id="menuGrid"></div>
  </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
