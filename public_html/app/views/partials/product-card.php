<?php
/** Reusable product card: listings, related products, search results. */
$name = (string) $product['name'];
$label = $name;
if (($product['subtitle'] ?? '') !== '') {
    $label .= ' (' . $product['subtitle'] . ')';
}
?>
<div class="col-md-3 col-sm-6 col-xs-12 product-card">
  <a href="<?= e(url('products/' . $product['slug'])) ?>">
    <div class="product-card-image">
      <img src="<?= e(asset($product['image'])) ?>"
           alt="<?= e($product['image_alt'] ?: $label) ?>"
           width="300" height="300" loading="lazy">
    </div>
    <div class="product-card-body">
      <h3><?= e($label) ?></h3>
      <span class="product-card-more">View details <i class="fa fa-angle-right"></i></span>
    </div>
  </a>
</div>
