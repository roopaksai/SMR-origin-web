<?php /** @var array $seo */ ?>
<section class="notfound">
  <div class="container">
    <div class="notfound__code" aria-hidden="true">404</div>
    <h1>We cannot find that page</h1>
    <p>The address may have changed, or the page may have been removed. Our full product range is one click away.</p>
    <div class="notfound__actions">
      <a class="btn" href="<?= e(url('products')) ?>">Browse products</a>
      <a class="btn btn--outline" href="<?= e(url('contact')) ?>">Contact us</a>
    </div>
  </div>
</section>
