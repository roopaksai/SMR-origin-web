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

$active = static function (string $prefix) use ($path): string {
    if ($prefix === '/') {
        return $path === '/' ? 'active' : '';
    }

    return $path === $prefix || str_starts_with($path, $prefix . '/') ? 'active' : '';
};

$phone    = Settings::get('phone');
$socials  = array_filter([
    'facebook' => Settings::get('facebook'),
    'twitter'  => Settings::get('twitter'),
    'youtube'  => Settings::get('youtube'),
    'linkedin' => Settings::get('linkedin'),
]);
?>
<div class="topbar fulldark">
  <div class="container">
    <div class="topbar-left-items">
      <div class="margin-top1"></div>
      <ul class="toplist toppadding pull-left paddtop1">
        <li class="rightl"><h5 class="droid-serif text-green"><?= e(Settings::get('company_name')) ?></h5></li>
        <li><h5 class="droid-serif text-green">Contact: <a href="tel:<?= e(Settings::phoneDigits()) ?>"><?= e($phone) ?></a></h5></li>
      </ul>
    </div>

    <div class="topbar-middle-logo nobg">
      <a href="<?= e(url('')) ?>"><img src="<?= e(asset('images/logo01.jpg')) ?>" alt="SMR Agro Nutrients" width="190" height="103"></a>
    </div>

    <?php if ($socials !== []): ?>
    <div class="topbar-right-items pull-right">
      <div class="margin-top1"></div>
      <ul class="toplist toppadding">
        <?php $last = array_key_last($socials); foreach ($socials as $network => $link): ?>
        <li class="<?= $network === $last ? 'last' : '' ?>"><a href="<?= e($link) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($network)) ?>"><i class="fa fa-<?= e($network) ?>"></i></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>
  </div>
</div>
<div class="clearfix"></div>

<div id="header">
  <div class="container">
    <div class="navbar navbar-default yamm">
      <div class="navbar-header">
        <button type="button" data-toggle="collapse" data-target="#navbar-collapse-grid" class="navbar-toggle" aria-label="Menu">
          <span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span>
        </button>
      </div>
      <nav id="navbar-collapse-grid" class="navbar-collapse collapse">
        <ul class="nav navbar-nav">
          <li><a href="<?= e(url('')) ?>" class="<?= $active('/') ?>">Home</a></li>
          <li><a href="<?= e(url('about')) ?>" class="<?= $active('/about') ?>">About Us</a></li>

          <li class="dropdown">
            <a href="<?= e(url('products')) ?>" class="<?= $active('/products') ?>">Products <i class="fa fa-angle-down"></i></a>
            <ul class="dropdown-menu" role="menu">
              <?php foreach (Categories::all() as $category): ?>
              <?php if (Products::countIn((string) $category['slug']) === 0) { continue; } ?>
              <li><a href="<?= e(url('products?category=' . $category['slug'])) ?>"><?= e($category['name']) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </li>

          <li class="dropdown">
            <a href="<?= e(url('gallery')) ?>" class="<?= $active('/gallery') ?>">Gallery <i class="fa fa-angle-down"></i></a>
            <ul class="dropdown-menu three" role="menu">
              <li><a href="<?= e(url('gallery')) ?>">IMAGE GALLERY</a></li>
              <li><a href="<?= e(url('gallery/events')) ?>">EVENT GALLERY</a></li>
            </ul>
          </li>

          <li><a href="<?= e(url('contact')) ?>" class="<?= $active('/contact') ?>">Contact Us</a></li>
        </ul>
        <a class="btn btn-orange-2 btn-xround pull-right top-margin" href="<?= e(url('contact')) ?>">SEND ENQUIRY</a>
      </nav>
    </div>
  </div>
</div>
<div class="clearfix"></div>
