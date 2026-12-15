<?php
/**
 * ONE template for every fertilizer. Adding a product is a JSON record,
 * not a new PHP file.
 *
 * @var array $product
 */
$categoryName = Categories::name((string) $product['category']);
$title        = (string) $product['name'];
if (($product['subtitle'] ?? '') !== '') {
    $title .= ' (' . $product['subtitle'] . ')';
}

$composition = $product['composition'] ?? [];
$advantages  = $product['advantages'] ?? [];
$crops       = $product['crops'] ?? [];
$related     = Products::related($product, 3);
?>
<section>
  <div class="pagenation-holder">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <h4><?= e($categoryName) ?></h4>
        </div>
        <div class="col-md-6 text-right">
          <div class="pagenation_links">
            <a href="<?= e(url('')) ?>">Home</a><i> / </i><a href="<?= e(url('products')) ?>">Products</a><i> / </i><?= e($categoryName) ?>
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
      <div class="col-md-6 col-sm-12 col-xs-12 bmargin">
        <h1 class="uppercase less-mar2 product-title"><?= e($title) ?></h1>
        <div class="title-rule"></div>
        <div class="clearfix"></div>
        <br>

        <?php if (!empty($product['intro'])): ?>
          <?php foreach ($product['intro'] as $paragraph): ?>
          <p class="product-copy"><?= e($paragraph) ?></p>
          <?php endforeach; ?>
        <?php endif; ?>

        <?php if ($advantages !== [] || $crops !== []): ?>
          <?php if (($product['advantages_title'] ?? '') !== ''): ?>
          <p class="product-copy"><strong><?= e($product['advantages_title']) ?></strong></p>
          <?php endif; ?>

          <ul class="product-list">
            <?php foreach ($advantages as $bullet): ?>
            <li><?= e($bullet) ?></li>
            <?php endforeach; ?>
            <?php if ($crops !== []): ?>
            <li>Crops: <?= e(implode(', ', $crops)) ?>.</li>
            <?php endif; ?>
          </ul>
        <?php endif; ?>

        <?php foreach ($product['outro'] ?? [] as $paragraph): ?>
        <p class="product-copy"><?= e($paragraph) ?></p>
        <?php endforeach; ?>
      </div>

      <?php if (!empty($product['image'])): ?>
      <div class="col-md-6 col-sm-12 col-xs-6 bmargin">
        <img src="<?= e(asset($product['image'])) ?>"
             alt="<?= e($product['image_alt'] ?: $title) ?>"
             class="img-responsive product-hero"
             width="500" height="500" loading="eager">
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>
<div class="clearfix"></div>

<?php if ($composition !== []): ?>
<section class="sec-padd">
  <div class="container">
    <div class="row no-gutter">
      <div class="col-md-4 col-sm-6 col-xs-12">
        <div class="pricetable-top-bg-strip"></div>
        <div class="pricetable-holder7">
          <div class="title-box">
            <h2 class="title font-weight-5 less-mar2">Composition</h2>
          </div>
          <ul class="features-list">
            <?php foreach ($composition as $row): ?>
            <li><?= e($row['parameter']) ?></li>
            <?php endforeach; ?>
          </ul>
          <div class="clearfix"></div>
        </div>
      </div>

      <div class="col-md-4 col-sm-6 col-xs-12">
        <div class="pricetable-top-bg-strip"></div>
        <div class="pricetable-holder7">
          <div class="title-box">
            <h2 class="title font-weight-5 less-mar2">Guaranteed (% w/w)</h2>
          </div>
          <ul class="features-list">
            <?php foreach ($composition as $row): ?>
            <li><?= e($row['value']) ?></li>
            <?php endforeach; ?>
          </ul>
          <div class="clearfix"></div>
        </div>
      </div>
    </div>
  </div>
</section>
<div class="clearfix"></div>
<?php endif; ?>

<section class="sec-padding">
  <div class="container">
    <div class="row">
      <div class="col-md-8 col-centered text-center">
        <h3 class="uppercase section-title text-bold">Need technical guidance on <?= e($product['name']) ?>?</h3>
        <p>Talk to our agronomy team about dosage, compatibility and the right schedule for your crop.</p>
        <br>
        <a class="btn btn-orange-2 btn-xround" href="<?= e(url('contact')) ?>">Send Enquiry</a>
      </div>
    </div>
  </div>
</section>
<div class="clearfix"></div>

<?php if ($related !== []): ?>
<section class="sec-padding section-light">
  <div class="container">
    <div class="row">
      <div class="col-xs-12 text-center">
        <h2 class="section-title-1 uppercase">Other products</h2>
        <div class="title-line-8"></div>
      </div>
      <div class="clearfix"></div>
      <?php foreach ($related as $item): ?>
      <?php View::partial('product-card', ['product' => $item]); ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<div class="clearfix"></div>
<?php endif; ?>
