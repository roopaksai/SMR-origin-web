<?php
$socialIcons = [
    'facebook' => '<path d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H8v3h2v7h3v-7h3l1-3h-4v-2c0-.6.4-1 1-1z"/>',
    'twitter'  => '<path d="M4 4h4.2l4.1 5.6L17.2 4H20l-6 7 6.3 9h-4.2l-4.4-6-5 6H4l6.4-7.4L4 4z"/>',
    'youtube'  => '<path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8zM10 15.5v-7l6 3.5-6 3.5z"/>',
    'linkedin' => '<path d="M6.5 8H3.6v12h2.9V8zM5 6.6a1.7 1.7 0 1 0 0-3.4 1.7 1.7 0 0 0 0 3.4zM20.4 20h-2.9v-6.3c0-1.5-.5-2.5-1.9-2.5-1 0-1.6.7-1.9 1.4-.1.2-.1.6-.1.9V20h-2.9s.1-10.8 0-12h2.9v1.7c.4-.6 1.1-1.5 2.8-1.5 2 0 3.9 1.3 3.9 4.2V20z"/>',
];
?>
<footer class="site-footer">
  <div class="container">
    <div class="footer__top">
      <div class="footer__brand">
        <img src="<?= e(asset('images/logo.png')) ?>" alt="SMR Agro Nutrients" width="150" height="81">
        <p>SMR Agro Nutrients Pvt Ltd was established in the year 2013, with the brand name of &ldquo;JAGATHI&rdquo;, by well competent and proficient members from the Agriculture and Horticulture background.</p>
        <p><a href="<?= e(url('about')) ?>">Read more about us &rarr;</a></p>
        <?php
        $links = [];
        foreach ($socialIcons as $key => $pathData) {
            $link = Settings::get($key);
            if ($link !== '') {
                $links[] = '<a href="' . e($link) . '" target="_blank" rel="noopener" aria-label="' . e(ucfirst($key)) . '"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">' . $pathData . '</svg></a>';
            }
        }
        if ($links !== []) {
            echo '<div class="social">' . implode('', $links) . '</div>';
        }
        ?>
      </div>

      <div>
        <h2 class="footer__title">Quick links</h2>
        <ul class="footer__links">
          <li><a href="<?= e(url('')) ?>">Home</a></li>
          <li><a href="<?= e(url('about')) ?>">About Us</a></li>
          <li><a href="<?= e(url('products')) ?>">Products</a></li>
          <li><a href="<?= e(url('gallery')) ?>">Gallery</a></li>
          <li><a href="<?= e(url('contact')) ?>">Contact Us</a></li>
        </ul>
      </div>

      <div>
        <h2 class="footer__title">Products</h2>
        <ul class="footer__links">
          <?php foreach (Categories::all() as $category): ?>
          <li><a href="<?= e(url('products?category=' . $category['slug'])) ?>"><?= e($category['name']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div>
        <h2 class="footer__title">Corporate office</h2>
        <ul class="footer__contact">
          <li>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <span><?= e(Settings::get('company_name')) ?><br><?= e(Settings::get('address_line1')) ?>, <?= e(Settings::get('address_line2')) ?><br><?= e(Settings::get('address_line3')) ?></span>
          </li>
          <li>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <a href="tel:<?= e(Settings::phoneDigits()) ?>"><?= e(Settings::get('phone')) ?></a>
          </li>
          <li>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
            <a href="mailto:<?= e(Settings::get('email')) ?>"><?= e(Settings::get('email')) ?></a>
          </li>
        </ul>
      </div>
    </div>

    <div class="footer__bottom">
      <span>&copy; <?= date('Y') ?> <?= e(Settings::get('company_name')) ?>, Telangana. All rights reserved.</span>
      <span><a href="<?= e(url('sitemap.xml')) ?>">Sitemap</a></span>
    </div>
  </div>
</footer>
