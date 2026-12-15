<?php
/**
 * About page copy. Wording is unchanged from the original site.
 * Structure: hero, lead, story, photo pair.
 */
?>
<section class="about-hero">
  <img class="about-hero__media" src="<?= e(asset('images/header-img1.webp')) ?>" alt="" loading="eager">
  <div class="container">
    <h1>We Are <span style="color: var(--green-600);">SMR</span></h1>
    <p>Agro Nutrients</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb">
      <a href="<?= e(url('')) ?>">Home</a>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
      <span aria-current="page">About Us</span>
    </nav>

    <div class="about-intro">
      <span class="eyebrow">Since 2013</span>
      <p class="about-lead">We provide the best quality nutrients and services to farmers and nutrition management. Providing Best quality nutrients and services to farmers and Nutrition Management.</p>
    </div>

    <div class="about-split">
      <div class="about-copy">
        <h2>About <span style="color: var(--green-600);">SMR</span> Agro Nutrients Pvt Ltd</h2>
        <p>SMR Agro Nutrients Pvt Ltd is established in the year 2013, with the brand name of &ldquo;JAGATHI&rdquo; by well competent and proficient members from the Agriculture and Horticulture background.</p>
        <p>The main motto of the company is to guide the Farmers in nutrition management by giving proper crop and nutrition schedules. Our vision is to become the best quality nutrients &amp; solutions provider to the farming community.</p>
      </div>
      <div class="about-media">
        <img src="<?= e(asset('images/abt-img1.webp')) ?>" alt="SMR Agro Nutrients" width="800" height="571" loading="lazy">
      </div>
    </div>

    <div class="about-story">
      <p>The Farmers have been realizing the low marginal profit or negative returns with conventional farming. With an introduction of micro irrigation and fertigation in India, yield levels of many horticultural and field crops have been increased many folds and the farm income substantially improved. Drip irrigation has saved 40 to 70% irrigation water along with 50 to 100% yield increase from many crops, thus increased water use efficiency and irrigation efficiency up to 90%. Hence micro irrigation and fertigation technique has been popularized among farmers. Water soluble fertilizers are meant for injection via micro irrigation system because of their higher solubility in water and higher uptake by plants. Fertigation with water soluble fertilizers reduced the fertilizer dose (25 to 30%), increased the fertilizers use efficiency and quality of farm produces. Most of the specialty water-soluble fertilizers are imported and became costly compared to conventional fertilizers. Hence optimum dose of fertilizers with proper fertigation scheduling have to be advocated farmers to save money towards fertilizers cost.</p>
    </div>

    <div class="about-facts">
      <div><span class="stat__value">2013</span><span class="stat__label">Established</span></div>
      <div><span class="stat__value">JAGATHI</span><span class="stat__label">Brand name</span></div>
      <div><span class="stat__value">Telangana</span><span class="stat__label">Head office</span></div>
    </div>
  </div>
</section>

<section class="cta-band">
  <img class="cta-band__media" src="<?= e(asset('images/abt-img3.webp')) ?>" alt="" loading="lazy">
  <div class="container">
    <h2>Talk to our agronomy team</h2>
    <p>Dosage, compatibility and crop schedules — ask us before you plan the next spray or fertigation round.</p>
    <a class="btn" href="<?= e(url('contact')) ?>">Send enquiry</a>
  </div>
</section>
