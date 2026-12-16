<?php
/**
 * ONE template for every product. Adding a product is a JSON record,
 * not a new PHP file.
 *
 * @var array $product
 */
$categoryName = Categories::name((string) $product['category']);
$title        = (string) $product['name'];
$chemicalName = trim((string) ($product['chemical_name'] ?? $product['subtitle'] ?? ''));
if ($chemicalName !== '') {
    $title .= ' (' . $chemicalName . ')';
}

$composition = $product['composition'] ?? [];
$description = trim((string) ($product['description'] ?? ''));
$labelImage  = trim((string) ($product['label_image'] ?? ''));
$related     = Products::related($product, 3);

$waDigits = Settings::phoneDigits('whatsapp');
$waText   = rawurlencode('Hello SMR Agro Nutrients, I would like to know more about ' . $title . '.');
?>
<section class="section section--tight">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb">
      <a href="<?= e(url('')) ?>">Home</a>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
      <a href="<?= e(url('products')) ?>">Products</a>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
      <a href="<?= e(url('products?category=' . $product['category'])) ?>"><?= e($categoryName) ?></a>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
      <span aria-current="page"><?= e((string) $product['name']) ?></span>
    </nav>

    <div class="product">
      <div class="product__body">
        <h1 class="product__title"><?= e($title) ?></h1>
        <span class="product__grade"><?= e($categoryName) ?></span>

        <div class="product__copy">
          <?php if ($description !== ''): ?>
            <?php foreach (preg_split('/\R\s*\R/', $description) ?: [] as $block): ?>
              <?php $block = trim((string) $block); if ($block === '') { continue; } ?>
              <?php $lines = array_values(array_filter(array_map('trim', preg_split('/\R/', $block) ?: []), static fn(string $l): bool => $l !== '')); ?>
              <?php $isList = $lines !== [] && array_reduce($lines, static fn(bool $carry, string $l): bool => $carry && str_starts_with($l, '- '), true); ?>
              <?php if ($isList): ?>
                <ul class="bullets">
                  <?php foreach ($lines as $line): ?>
                  <li><?= e(preg_replace('/^- /', '', $line) ?? $line) ?></li>
                  <?php endforeach; ?>
                </ul>
              <?php else: ?>
                <p><?= nl2br(e($block), false) ?></p>
              <?php endif; ?>
            <?php endforeach; ?>
          <?php else: ?>
            <?php foreach ($product['intro'] ?? [] as $paragraph): ?>
            <p><?= e($paragraph) ?></p>
            <?php endforeach; ?>

            <?php $advantages = $product['advantages'] ?? []; $crops = $product['crops'] ?? []; ?>
            <?php if ($advantages !== [] || $crops !== []): ?>
            <?php if (($product['advantages_title'] ?? '') !== ''): ?>
            <p><strong><?= e($product['advantages_title']) ?></strong></p>
            <?php endif; ?>
            <ul class="bullets">
              <?php foreach ($advantages as $bullet): ?>
              <li><?= e($bullet) ?></li>
              <?php endforeach; ?>
              <?php if ($crops !== []): ?>
              <li>Crops: <?= e(implode(', ', $crops)) ?>.</li>
              <?php endif; ?>
            </ul>
            <?php endif; ?>

            <?php foreach ($product['outro'] ?? [] as $paragraph): ?>
            <p><?= e($paragraph) ?></p>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <?php if (!empty($product['image'])): ?>
      <div class="product__media">
        <img src="<?= e(asset($product['image'])) ?>"
             alt="<?= e($product['image_alt'] ?: $title) ?>"
             width="500" height="500" loading="eager">
      </div>
      <?php endif; ?>
    </div>

    <div class="product-cta">
      <p>Need technical guidance on <?= e((string) $product['name']) ?>?</p>
      <div class="product-cta__actions">
        <a class="btn" href="<?= e(url('contact')) ?>">Send enquiry</a>
        <?php if ($waDigits !== ''): ?>
        <a class="btn btn--outline" href="https://wa.me/<?= e($waDigits) ?>?text=<?= e($waText) ?>" target="_blank" rel="noopener">WhatsApp us</a>
        <?php endif; ?>
      </div>
    </div>

    <?php if ($composition !== []): ?>
    <div class="spec">
      <div class="spec__head">
        <h2>Composition</h2>
        <span>Guaranteed (% w/w)</span>
      </div>
      <table>
        <caption class="visually-hidden">Composition of <?= e($title) ?></caption>
        <tbody>
          <?php foreach ($composition as $row): ?>
          <tr>
            <th scope="row"><?= e($row['parameter']) ?></th>
            <td><?= e($row['value']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php if ($related !== []): ?>
<section class="section section--surface">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Keep browsing</span>
      <h2>Other products</h2>
    </div>
    <div class="card-grid">
      <?php foreach ($related as $item): ?>
      <?php View::partial('product-card', ['product' => $item]); ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($waDigits !== ''): ?>
<a class="mobile-cta" href="https://wa.me/<?= e($waDigits) ?>?text=<?= e($waText) ?>" target="_blank" rel="noopener">
  <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.3 14.1c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .1-1.7-.1a12 12 0 0 1-6.9-6.1c-.5-.9-.7-1.7-.5-2.4.1-.5.6-1.1 1-1.3.2-.1.5-.1.7 0 .2.1.8 1.3.9 1.5.1.2 0 .4-.1.6l-.5.6c-.1.2-.2.3 0 .6a9 9 0 0 0 3.9 3.3c.3.1.5.1.7-.1l.8-.9c.2-.2.4-.2.6-.1l1.6.8c.2.1.4.2.4.4s0 .8-.1 1z"/></svg>
  Enquire on WhatsApp
</a>
<?php endif; ?>
