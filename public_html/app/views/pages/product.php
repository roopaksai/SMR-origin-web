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
$fullTitle    = $chemicalName !== '' ? ($title . ' (' . $chemicalName . ')') : $title;

$composition = $product['composition'] ?? [];
$description = trim((string) ($product['description'] ?? ''));
$labelImage  = trim((string) ($product['label_image'] ?? ''));
$leaflet     = trim((string) ($product['leaflet'] ?? ''));
$mainImage   = trim((string) ($product['image'] ?? ''));
$related     = Products::related($product, 3);

$waDigits = Settings::phoneDigits('whatsapp');
$waText   = rawurlencode('Hello SMR Agro Nutrients, I would like to know more about ' . $fullTitle . '.');

$thumbs = [];
if ($mainImage !== '') {
    $thumbs[] = ['src' => $mainImage, 'alt' => $product['image_alt'] ?: $fullTitle, 'label' => 'Product'];
}
if ($labelImage !== '') {
    $thumbs[] = ['src' => $labelImage, 'alt' => $title . ' label', 'label' => 'Label'];
}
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

    <div style="margin: 0 0 18px;">
      <a class="chip" href="<?= e(url('products')) ?>">&#8592; Back to products</a>
    </div>

    <div class="product-detail">
      <div class="product-detail__media">
        <?php if ($mainImage !== ''): ?>
        <img id="product-main-image"
             src="<?= e(asset($mainImage)) ?>"
             data-default-src="<?= e(asset($mainImage)) ?>"
             data-default-alt="<?= e($product['image_alt'] ?: $fullTitle) ?>"
             alt="<?= e($product['image_alt'] ?: $fullTitle) ?>"
             width="700" height="700" loading="eager">
        <?php endif; ?>
      </div>

      <div class="product-detail__info">
        <span class="eyebrow"><?= e($categoryName) ?></span>
        <h1 class="product-detail__name"><?= e($title) ?></h1>
        <?php if ($chemicalName !== ''): ?>
        <p class="product-detail__chem"><?= e($chemicalName) ?></p>
        <?php endif; ?>

        <?php if (count($thumbs) > 1): ?>
        <p class="product-detail__label">Product images</p>
        <div class="product-detail__thumbs" aria-label="Product images">
          <?php foreach ($thumbs as $i => $thumb): ?>
          <button type="button"
                  class="product-detail__thumb <?= $i === 0 ? 'is-active' : '' ?>"
                  data-image="<?= e(asset($thumb['src'])) ?>"
                  data-alt="<?= e($thumb['alt']) ?>"
                  aria-label="Show <?= e($thumb['label']) ?> image"
                  aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>">
            <img src="<?= e(asset($thumb['src'])) ?>" alt="" width="88" height="88" loading="lazy">
          </button>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="product-detail__actions">
          <?php if ($leaflet !== ''): ?>
          <a class="btn" href="<?= e(asset($leaflet)) ?>" target="_blank" rel="noopener">View leaflet (PDF)</a>
          <?php endif; ?>
          <a class="btn btn--outline" href="<?= e(url('contact')) ?>">Send enquiry</a>
          <?php if ($waDigits !== ''): ?>
          <a class="btn btn--outline" href="https://wa.me/<?= e($waDigits) ?>?text=<?= e($waText) ?>" target="_blank" rel="noopener">WhatsApp us</a>
          <?php endif; ?>
        </div>

        <p style="margin:16px 0 0;">
          <a href="<?= e(url('products?q=' . rawurlencode((string) $product['name']) . '#product-search')) ?>" style="color:var(--green-700);font-weight:600;text-decoration:underline;">Search similar products</a>
        </p>

        <dl class="product-facts">
          <div><dt>Product</dt><dd><?= e($title) ?></dd></div>
          <div><dt>Chemical composition</dt><dd><?= e($chemicalName !== '' ? $chemicalName : 'Not published') ?></dd></div>
          <div><dt>Product type</dt><dd><?= e($categoryName) ?></dd></div>
          <div><dt>Brand</dt><dd>JAGATHI</dd></div>
        </dl>
      </div>
    </div>

    <?php $faqs = Seo::productFaqs($product); ?>
    <section class="product-faq" aria-labelledby="product-faq-title">
      <h2 id="product-faq-title">Frequently asked questions</h2>
      <?php foreach ($faqs as [$question, $answer]): ?>
      <div class="faq-item">
        <h3><?= e($question) ?></h3>
        <p><?= e($answer) ?></p>
      </div>
      <?php endforeach; ?>
    </section>

    <?php if ($description !== ''): ?>
    <div class="product__copy" style="margin-top:32px; max-width: 900px;">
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
    </div>
    <?php endif; ?>

    <?php if ($composition !== []): ?>
    <div class="spec">
      <div class="spec__head">
        <h2>Composition</h2>
        <span>Guaranteed (% w/w)</span>
      </div>
      <table>
        <caption class="visually-hidden">Composition of <?= e($fullTitle) ?></caption>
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

<?php if (count($thumbs) > 1): ?>
<script>
(function () {
  var main = document.getElementById('product-main-image');
  var thumbs = Array.prototype.slice.call(document.querySelectorAll('.product-detail__thumb[data-image]'));
  if (!main || !thumbs.length) return;

  thumbs.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var src = btn.getAttribute('data-image');
      var alt = btn.getAttribute('data-alt') || main.alt;
      if (!src) return;

      main.src = src;
      main.alt = alt;

      thumbs.forEach(function (b) {
        var active = b === btn;
        b.classList.toggle('is-active', active);
        b.setAttribute('aria-pressed', active ? 'true' : 'false');
      });
    });
  });
})();
</script>
<?php endif; ?>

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
