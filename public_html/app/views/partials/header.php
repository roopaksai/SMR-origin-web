<?php
/** One navigation for the whole site. Categories come from app/data/categories.json */
$path = (string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$base = base_path();
if ($base !== '' && str_starts_with($path, $base)) {
    $path = substr($path, strlen($base));
}
$path = $path === '' ? '/' : rtrim($path, '/');
if ($path === '') {
    $path = '/';
}

$active = static function (string $prefix) use ($path): bool {
    if ($prefix === '/') {
        return $path === '/';
    }

    return $path === $prefix || str_starts_with($path, $prefix . '/');
};

$phone   = Settings::get('phone');
$email   = Settings::get('email');
$address = Settings::address();
?>
<a class="skip-link" href="#main">Skip to content</a>

<div class="topbar">
  <div class="container topbar__inner">
    <span class="topbar__note">Established 2013 &middot; JAGATHI &middot; <?= e($address) ?></span>
    <div class="topbar__links">
      <a href="tel:<?= e(Settings::phoneDigits()) ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        <span><?= e($phone) ?></span>
      </a>
      <span class="topbar__sep" aria-hidden="true"></span>
      <a class="topbar__email" href="mailto:<?= e($email) ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
        <span><?= e($email) ?></span>
      </a>
    </div>
  </div>
</div>

<header class="site-header" id="site-header">
  <div class="container header__inner">
    <a class="brand" href="<?= e(url('')) ?>">
      <img src="<?= e(asset('images/logo.png')) ?>" alt="SMR Agro Nutrients" width="190" height="103">
    </a>

    <nav class="nav" id="site-nav" aria-label="Main">
      <ul class="nav__list">
        <li><a class="nav__link <?= $active('/') ? 'is-active' : '' ?>" href="<?= e(url('')) ?>">Home</a></li>
        <li><a class="nav__link <?= $active('/about') ? 'is-active' : '' ?>" href="<?= e(url('about')) ?>">About Us</a></li>

        <li>
          <details class="nav-drop <?= $active('/products') ? 'is-active' : '' ?>">
            <summary class="<?= $active('/products') ? 'is-active' : '' ?>">
              Products
              <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </summary>
            <div class="nav-drop__panel">
              <a href="<?= e(url('products')) ?>">All products</a>
              <?php foreach (Categories::all() as $category): ?>
              <?php if (Products::countIn((string) $category['slug']) === 0) { continue; } ?>
              <a href="<?= e(url('products?category=' . $category['slug'])) ?>"><?= e($category['name']) ?></a>
              <?php endforeach; ?>
            </div>
          </details>
        </li>

        <li>
          <details class="nav-drop <?= $active('/gallery') ? 'is-active' : '' ?>">
            <summary class="<?= $active('/gallery') ? 'is-active' : '' ?>">
              Gallery
              <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </summary>
            <div class="nav-drop__panel">
              <a href="<?= e(url('gallery')) ?>">Image Gallery</a>
              <a href="<?= e(url('gallery/events')) ?>">Event Gallery</a>
            </div>
          </details>
        </li>

        <li><a class="nav__link <?= $active('/contact') ? 'is-active' : '' ?>" href="<?= e(url('contact')) ?>">Contact Us</a></li>
      </ul>
    </nav>

    <div class="header__actions">
      <a class="btn btn--sm btn--outline btn--download" href="<?= e(asset('leaflets-smragro/smr-pdf/Broucher.pdf')) ?>" download="SMR-Agro-Nutrients-Brochure.pdf" aria-label="Download brochure">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        <span>Brochure</span>
      </a>
      <a class="btn btn--sm btn--enquire" href="<?= e(url('contact')) ?>">Send enquiry</a>
      <button type="button" class="nav-toggle" id="nav-toggle" aria-expanded="false" aria-controls="site-nav" aria-label="Open menu">
        <svg class="icon-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
        <svg class="icon-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
      </button>
    </div>
  </div>
</header>
