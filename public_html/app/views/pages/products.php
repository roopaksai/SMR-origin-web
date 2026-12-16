<?php
/**
 * @var array       $products        published products to show
 * @var string|null $activeCategory  slug of the selected category, or null
 */
$categories = Categories::all();
$activeName = $activeCategory !== null ? Categories::name($activeCategory) : null;
$heading    = $activeName ?? '100% Water Soluble Fertilizers';
$link       = static fn(?string $slug): string => url($slug === null ? 'products' : 'products?category=' . $slug);
$count      = count($products);
?>
<section class="page-head">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb">
      <a href="<?= e(url('')) ?>">Home</a>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
      <?php if ($activeName !== null): ?>
      <a href="<?= e(url('products')) ?>">Products</a>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
      <span aria-current="page"><?= e($activeName) ?></span>
      <?php else: ?>
      <span aria-current="page">Products</span>
      <?php endif; ?>
    </nav>

    <h1><?= e($heading) ?></h1>
    <p><?php if ($activeCategory !== null): ?><?= $count ?> product<?= $count === 1 ? '' : 's' ?> in this category.<?php else: ?>Speciality water-soluble fertilizers, secondary nutrients and micronutrients manufactured for fertigation and foliar application.<?php endif; ?></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="filters">
      <div class="search" id="product-search-wrap">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
        <label class="visually-hidden" for="product-search">Search products</label>
        <input type="search" id="product-search" placeholder="Search by product name, chemical name, or category" autocomplete="off">
      </div>

      <ul class="chips">
        <li><a class="chip <?= $activeCategory === null ? 'is-current' : '' ?>" href="<?= e($link(null)) ?>">All products</a></li>
        <?php foreach ($categories as $category): ?>
        <?php if (Products::countIn((string) $category['slug']) === 0) { continue; } ?>
        <li><a class="chip <?= $activeCategory === $category['slug'] ? 'is-current' : '' ?>" href="<?= e($link((string) $category['slug'])) ?>"><?= e($category['name']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <?php if ($products === []): ?>
    <div class="empty">
      <h2>No products are published in this category yet</h2>
      <p>Please contact us for the current range.</p>
      <a class="btn" href="<?= e(url('contact')) ?>">Contact us</a>
    </div>
    <?php else: ?>
    <div class="card-grid" id="product-grid">
      <?php foreach ($products as $product): ?>
      <?php View::partial('product-card', ['product' => $product]); ?>
      <?php endforeach; ?>
    </div>

    <div class="empty no-results" id="no-results">
      <h2>No products match that search</h2>
      <p>Try a shorter word, a product name, or a grade such as 13-00-45.</p>
      <a class="btn btn--outline" href="<?= e($link($activeCategory)) ?>">Clear search</a>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php if ($activeCategory !== null): ?>
<?php $faqs = Seo::categoryFaqs($activeCategory); ?>
<section class="section section--tight">
  <div class="container">
    <div class="category-info">
      <h2>About <?= e($activeName) ?></h2>
      <p><?= e($faqs[0][1]) ?></p>
    </div>

    <div class="product-faq" aria-labelledby="category-faq-title">
      <h2 id="category-faq-title">Frequently asked questions</h2>
      <?php foreach ($faqs as [$question, $answer]): ?>
      <div class="faq-item">
        <h3><?= e($question) ?></h3>
        <p><?= e($answer) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="cta-band">
  <img class="cta-band__media" src="<?= e(asset('images/slide2.webp')) ?>" alt="" loading="lazy">
  <div class="container">
    <h2>Prominent name in the plant nutrients segment</h2>
    <p>Providing best quality nutrients and services to farmers and nutrition management.</p>
    <a class="btn" href="<?= e(url('contact')) ?>">Send enquiry</a>
  </div>
</section>
