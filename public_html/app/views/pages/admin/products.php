<?php
/** @var array $products */
$published = count(array_filter($products, static fn(array $p): bool => ($p['status'] ?? '') === 'published'));
?>
<header class="page-head">
  <h1>Products</h1>
  <p class="lead">
    <?= count($products) ?> products, <?= $published ?> published.
    Adding one here creates its page, its menu entry, its sitemap entry and its structured data — no files to edit.
  </p>
</header>

<p><a class="btn" href="<?= e(url('admin/product.php')) ?>">+ Add product</a></p>

<?php if ($products === []): ?>
<div class="card"><p class="muted" style="margin:0">No products yet. Use “Add product” to create the first one.</p></div>
<?php else: ?>
<div class="toolbar">
  <div class="search-field">
    <label class="visually-hidden" for="admin-search">Search products</label>
    <input type="search" id="admin-search" placeholder="Search name, grade or URL" autocomplete="off">
  </div>
  <select id="admin-status" aria-label="Filter by status">
    <option value="">All statuses</option>
    <option value="published">Published</option>
    <option value="draft">Draft</option>
  </select>
  <span class="count" id="admin-count"><?= count($products) ?> shown</span>
</div>

<div class="table-wrap">
  <table class="grid" id="admin-products">
    <thead>
      <tr>
        <th class="col-image" style="width:64px">Image</th>
        <th>Product</th>
        <th class="col-cat" style="width:210px">Category</th>
        <th style="width:100px">Status</th>
        <th class="col-order" style="width:70px">Order</th>
        <th class="col-updated" style="width:110px">Updated</th>
        <th style="width:190px"></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($products as $product): ?>
      <tr data-name="<?= e(strtolower($product['name'] . ' ' . ($product['subtitle'] ?? '') . ' ' . $product['slug'])) ?>"
          data-status="<?= e($product['status'] ?? 'draft') ?>">
        <td class="col-image">
          <?php if (!empty($product['image'])): ?>
          <img src="<?= e(asset($product['image'])) ?>" alt="" width="44" height="44" style="object-fit:contain;background:#F6F8F5;border:1px solid var(--line);border-radius:6px">
          <?php endif; ?>
        </td>
        <td>
          <strong><?= e($product['name']) ?></strong>
          <?php if (($product['subtitle'] ?? '') !== ''): ?>
          <div class="muted"><?= e($product['subtitle']) ?></div>
          <?php endif; ?>
          <div class="muted">/products/<?= e($product['slug']) ?></div>
        </td>
        <td class="col-cat"><?= e(Categories::name((string) $product['category'])) ?></td>
        <td>
          <span class="badge <?= ($product['status'] ?? '') === 'published' ? 'badge-live' : 'badge-draft' ?>">
            <?= ($product['status'] ?? '') === 'published' ? 'Live' : 'Draft' ?>
          </span>
        </td>
        <td class="col-order"><?= (int) ($product['order'] ?? 0) ?></td>
        <td class="col-updated muted"><?= e($product['updated'] ?? '') ?></td>
        <td style="text-align:right;white-space:nowrap">
          <a class="btn btn-secondary btn-small" href="<?= e(url('admin/product.php?slug=' . urlencode((string) $product['slug']))) ?>">Edit</a>
          <?php if (($product['status'] ?? '') === 'published'): ?>
          <a class="btn btn-secondary btn-small" href="<?= e(url('products/' . $product['slug'])) ?>" target="_blank" rel="noopener">View</a>
          <?php endif; ?>
          <form method="post" action="<?= e(url('admin/product.php')) ?>" class="inline-form" onsubmit="return confirm('Delete <?= e(addslashes((string) $product['name'])) ?>? This cannot be undone.');">
            <?= Csrf::field() ?>
            <input type="hidden" name="delete" value="<?= e($product['slug']) ?>">
            <button type="submit" class="btn btn-danger btn-small">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<p class="muted" id="admin-empty" hidden>No products match that filter.</p>

<script>
(function () {
    var search = document.getElementById('admin-search');
    var status = document.getElementById('admin-status');
    var table = document.getElementById('admin-products');
    var count = document.getElementById('admin-count');
    var empty = document.getElementById('admin-empty');
    if (!search || !table) { return; }

    var rows = Array.prototype.slice.call(table.querySelectorAll('tbody tr'));

    var apply = function () {
        var term = search.value.trim().toLowerCase();
        var wanted = status ? status.value : '';
        var shown = 0;

        rows.forEach(function (row) {
            var match = (term === '' || row.getAttribute('data-name').indexOf(term) !== -1)
                && (wanted === '' || row.getAttribute('data-status') === wanted);
            row.hidden = !match;
            if (match) { shown += 1; }
        });

        count.textContent = shown + ' shown';
        if (empty) { empty.hidden = shown !== 0; }
    };

    search.addEventListener('input', apply);
    if (status) { status.addEventListener('change', apply); }
})();
</script>
<?php endif; ?>
