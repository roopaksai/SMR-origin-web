<?php
$socialIcons = [
    'facebook' => 'fa-facebook',
    'twitter'  => 'fa-twitter',
    'youtube'  => 'fa-youtube',
    'linkedin' => 'fa-linkedin',
];
?>
<section class="section-dark sec-padding">
  <div class="container">
    <div class="row">
      <div class="col-md-3 col-sm-6 colmargin">
        <div class="footer-logo"><img src="<?= e(asset('images/logo01.jpg')) ?>" alt="SMR Agro Nutrients" width="150" height="81"></div>
        <ul class="address-info">
          <li style="text-align:center;">SMR Agro Nutrients Pvt Ltd is established in the year 2013, with the brand name of &ldquo;JAGATHI&rdquo; by well competent and proficient members from the Agriculture and Horticulture background....<a href="<?= e(url('about')) ?>"><u>read more</u></a></li>
        </ul>
      </div>

      <div class="col-md-3 col-sm-6 colmargin tex-left">
        <h4 class="uppercase footer-title less-mar3">Corporate Office</h4>
        <div class="footer-title-bottomstrip"></div>
        <div class="clearfix"></div>
        <ul class="address-info">
          <li><?= e(Settings::get('company_name')) ?>.,</li>
          <li><?= e(Settings::get('address_line1')) ?>, <?= e(Settings::get('address_line2')) ?>,</li>
          <li><?= e(Settings::get('address_line3')) ?></li>
          <li><i class="fa fa-phone"></i> Phone: <a href="tel:<?= e(Settings::phoneDigits()) ?>"><?= e(Settings::get('phone')) ?></a></li>
          <li class="last"><i class="fa fa-envelope"></i> Email: <a href="mailto:<?= e(Settings::get('email')) ?>"><?= e(Settings::get('email')) ?></a></li>
        </ul>
      </div>

      <div class="col-md-3 col-sm-6 colmargin tex-left">
        <h4 class="uppercase footer-title less-mar3">Quick links</h4>
        <div class="footer-title-bottomstrip"></div>
        <div class="clearfix"></div>
        <ul class="usefull-links tex-left">
          <li><a href="<?= e(url('about')) ?>"><i class="fa fa-angle-right"></i> About Us</a></li>
          <li><a href="<?= e(url('products')) ?>"><i class="fa fa-angle-right"></i> Products</a></li>
          <li><a href="<?= e(url('gallery')) ?>"><i class="fa fa-angle-right"></i> Gallery</a></li>
          <li><a href="<?= e(url('contact')) ?>"><i class="fa fa-angle-right"></i> Contact Us</a></li>
        </ul>
      </div>

      <div class="col-md-3 col-sm-6 colmargin clearfix">
        <h4 class="uppercase footer-title less-mar3">Products</h4>
        <div class="footer-title-bottomstrip"></div>
        <ul class="footer-tags">
          <?php foreach (Categories::all() as $category): ?>
          <li><a href="<?= e(url('products?category=' . $category['slug'])) ?>"><?= e($category['name']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</section>
<div class="clearfix"></div>

<section class="section-copyrights section-less-padding">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <?php
        $links = [];
        foreach ($socialIcons as $key => $icon) {
            $link = Settings::get($key);
            if ($link !== '') {
                $links[] = '<li><a href="' . e($link) . '" target="_blank" rel="noopener" aria-label="' . e($key) . '"><i class="fa ' . $icon . '"></i></a></li>';
            }
        }
        if ($links !== []) {
            echo '<ul class="social-icons-3">' . implode('', $links) . '</ul><div class="clearfix"></div><br>';
        }
        ?>
        <span>&copy; <?= date('Y') ?> <?= e(Settings::get('company_name')) ?>, Telangana. All rights reserved.</span>
      </div>
    </div>
  </div>
</section>
<div class="clearfix"></div>
