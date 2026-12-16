<?php
/** Reusable product card: listings, related products, search results. */
$name  = (string) $product['name'];
$grade = (string) ($product['chemical_name'] ?? $product['subtitle'] ?? '');
$search = strtolower($name . ' ' . $grade . ' ' . Categories::name((string) $product['category']));
?>
<article class="product-card" data-name="<?= e($search) ?>">
  <a class="product-card__link" href="<?= e(url('products/' . $product['slug'])) ?>">
    <div class="product-card__media">
      <img src="<?= e(asset($product['image'])) ?>"
           alt="<?= e($product['image_alt'] ?: $name) ?>"
           width="300" height="300" loading="lazy">
    </div>
    <div class="product-card__body">
      <h3 class="product-card__name"><?= e($name) ?></h3>
      <p class="product-card__grade"><?= e($grade !== '' ? $grade : Categories::name((string) $product['category'])) ?></p>
      <span class="product-card__more">
        View product
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
      </span>
    </div>
  </a>
</article>
