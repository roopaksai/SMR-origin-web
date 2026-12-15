<?php
/**
 * @var array       $products        published products to show
 * @var string|null $activeCategory  slug of the selected category, or null
 */
$categories = Categories::all();
$heading    = $activeCategory !== null ? Categories::name($activeCategory) : '100% WATER SOLUBLE FERTILIZERS';
$link = static fn(?string $slug): string => url($slug === null ? 'products' : 'products?category=' . $slug);
?>
<section>
  <div class="pagenation-holder">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <h4><?= e($activeCategory !== null ? $heading : 'Products') ?></h4>
        </div>
        <div class="col-md-6 text-right">
          <div class="pagenation_links">
            <a href="<?= e(url('')) ?>">Home</a><i> / </i><a href="<?= e(url('products')) ?>">Products</a><?php if ($activeCategory !== null): ?><i> / </i><?= e($heading) ?><?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<div class="clearfix"></div>

<section class="sec-padding">
  <div class="container">
    <div class="row">
      <div class="col-xs-12 text-center">
        <h1 class="section-title-1 uppercase"><?= e($heading) ?></h1>
        <div class="title-line-8"></div>
      </div>
      <div class="clearfix"></div>

      <div class="col-xs-12">
        <ul class="product-filters">
          <li><a href="<?= e($link(null)) ?>" class="<?= $activeCategory === null ? 'current' : '' ?>">All products</a></li>
          <?php foreach ($categories as $category): ?>
          <?php if (Products::countIn((string) $category['slug']) === 0) { continue; } ?>
          <li><a href="<?= e($link((string) $category['slug'])) ?>" class="<?= $activeCategory === $category['slug'] ? 'current' : '' ?>"><?= e($category['name']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="clearfix"></div>

      <?php if ($products === []): ?>
      <div class="col-xs-12 text-center">
        <p>No products are published in this category yet. Please <a href="<?= e(url('contact')) ?>">contact us</a> for the current range.</p>
      </div>
      <?php else: ?>
        <?php foreach ($products as $product): ?>
          <?php View::partial('product-card', ['product' => $product]); ?>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>
<div class="clearfix"></div>

<section class="parallax-section15">
  <div class="container sec-tpadding-1 sec-bpadding-1">
    <div class="row">
      <div class="col-md-8 col-centered">
        <h3 class="uppercase section-title text-white text-bold" style="padding-top:15px;">PROMINENT NAME IN PLANT NUTRIENTS SEGMENT</h3>
        <p class="text-white" style="font-size:18px; font-weight:bold;">Providing best quality nutrients and services to farmers and nutrition management.</p>
        <br><br>
        <a class="sh-btn sh-btn-blue sh-btn-medium sh-btn-round margin" href="<?= e(url('contact')) ?>">Send Enquiry</a>
      </div>
    </div>
  </div>
</section>
<div class="clearfix"></div>
