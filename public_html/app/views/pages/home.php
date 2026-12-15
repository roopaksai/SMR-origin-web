<?php
/**
 * Home page.
 *
 * @var array $featured
 */
$count       = count(Products::published());
$categories  = Categories::all();
$usedCats    = array_values(array_filter($categories, static fn(array $c): bool => Products::countIn((string) $c['slug']) > 0));
$catIcons    = [
    'water-soluble-speciality' => '<path d="M12 2.7s6.5 7.1 6.5 11.8a6.5 6.5 0 0 1-13 0C5.5 9.8 12 2.7 12 2.7z"/>',
    'secondary-nutrients'      => '<path d="M9 3h6M10 3v5.2L5.2 17a3.5 3.5 0 0 0 3.1 5h7.4a3.5 3.5 0 0 0 3.1-5L14 8.2V3"/><path d="M7.5 15h9"/>',
    'micro-nutrients'          => '<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9 7 7M17 17l2.1 2.1M19.1 4.9 17 7M7 17l-2.1 2.1"/>',
    'organic-products'         => '<path d="M12 22V12"/><path d="M12 12c0-5 3-8 8-8 0 5-3 8-8 8z"/><path d="M12 14c0-4-2.5-6.5-6.5-6.5C5.5 11.5 8 14 12 14z"/>',
];
?>
<section class="hero" id="hero">
  <div class="hero__media" aria-hidden="true">
    <img src="<?= e(asset('images/slide1.webp')) ?>" alt="" fetchpriority="high" data-index="0">
    <img src="<?= e(asset('images/slide2.webp')) ?>" alt="" data-index="1">
    <img src="<?= e(asset('images/header-img1.webp')) ?>" alt="" data-index="2">
    <img src="<?= e(asset('images/footerbg3.webp')) ?>" alt="" data-index="3">
  </div>
  <button type="button" class="hero__nav hero__nav--prev" aria-label="Previous slide">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
  </button>
  <button type="button" class="hero__nav hero__nav--next" aria-label="Next slide">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
  </button>
  <div class="container">
    <div class="hero__inner">
      <h1>Best Quality <em>Nutrients</em> &amp; Services</h1>
      <p><?= e(Settings::get('tagline')) ?>.</p>
      <div class="hero__actions">
        <a class="btn" href="<?= e(url('products')) ?>">Explore products</a>
        <a class="btn btn--ghost" href="<?= e(url('contact')) ?>">Send an enquiry</a>
      </div>
      <ul class="hero__facts">
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 12 2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg> Water-soluble speciality fertilizers</li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 12 2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg> Since 2013</li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 12 2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg> Telangana, India</li>
      </ul>
    </div>
  </div>
</section>

<section class="section--tight">
  <div class="container">
    <div class="stats">
      <div class="stat"><span class="stat__value">2013</span><span class="stat__label">Established</span></div>
      <div class="stat"><span class="stat__value"><?= $count ?></span><span class="stat__label">Products in range</span></div>
      <div class="stat"><span class="stat__value"><?= count($usedCats) ?></span><span class="stat__label">Product categories</span></div>
      <div class="stat"><span class="stat__value">Telangana</span><span class="stat__label">Head office</span></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="head-row">
      <div class="section-head">
        <span class="eyebrow">Our range</span>
        <h2>Featured products</h2>
        <p>Speciality water-soluble fertilizers, secondary nutrients and micronutrients for fertigation and foliar application.</p>
      </div>
      <a class="btn btn--outline btn--sm" href="<?= e(url('products')) ?>">View all products</a>
    </div>

    <div class="card-grid">
      <?php foreach (array_slice($featured, 0, 4) as $product): ?>
      <?php View::partial('product-card', ['product' => $product]); ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--surface">
  <div class="container">
    <div class="section-head section-head--center">
      <span class="eyebrow">Browse by need</span>
      <h2>Product categories</h2>
      <p>Every product is grouped by the nutrient role it plays in your crop schedule.</p>
    </div>

    <div class="cat-grid">
      <?php foreach ($usedCats as $category): ?>
      <a class="cat-tile" href="<?= e(url('products?category=' . $category['slug'])) ?>">
        <span class="cat-tile__icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><?= $catIcons[$category['slug']] ?? '<circle cx="12" cy="12" r="9"/>' ?></svg>
        </span>
        <h3><?= e($category['name']) ?></h3>
        <span class="cat-tile__count"><?= Products::countIn((string) $category['slug']) ?> products</span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="split">
      <div class="split__media">
        <img src="<?= e(asset('images/abt-img3.webp')) ?>" alt="SMR Agro Nutrients team in the field" loading="lazy" width="900" height="600">
      </div>
      <div class="split__body">
        <span class="eyebrow">About SMR</span>
        <h2>Rooted in agronomy, built for farmers</h2>
        <p>SMR Agro Nutrients Pvt Ltd was established in 2013 with the brand name &ldquo;JAGATHI&rdquo; by members from the Agriculture and Horticulture background. Our main motto is to guide farmers in nutrition management with proper crop and nutrition schedules.</p>
        <p>Our vision is to become the best quality nutrients and solutions provider to the farming community.</p>
        <a class="btn btn--outline" href="<?= e(url('about')) ?>">More about us</a>
      </div>
    </div>
  </div>
</section>

<section class="cta-band">
  <img class="cta-band__media" src="<?= e(asset('images/slide2.webp')) ?>" alt="" loading="lazy">
  <div class="container">
    <h2>Prominent name in the plant nutrients segment</h2>
    <p>Talk to our agronomy team about dosage, compatibility and the right schedule for your crop.</p>
    <a class="btn" href="<?= e(url('contact')) ?>">Send enquiry</a>
  </div>
</section>
