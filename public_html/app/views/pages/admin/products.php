<?php
/** @var array $products */
$published = count(array_filter($products, static fn(array $p): bool => ($p['status'] ?? '') === 'published'));
?>
<h1>Products</h1>
<p class="lead">
  <?= count($products) ?> products, <?= $published ?> published.
  Adding one here creates its page, its menu entry, its sitemap entry and its structured data — no files to edit.
</p>

<p><a class="btn" href="<?= e(url('admin/product.php')) ?>">+ Add product</a></p>

<?php if ($products === []): ?>
<div class="card"><p class="muted" style="margin:0">No products yet. Use “Add product” to create the first one.</p></div>
<?php else: ?>
<table class="grid">
  <thead>
    <tr>
      <th style="width:60px">Image</th>
      <th>Product</th>
      <th style="width:210px">Category</th>
      <th style="width:100px">Status</th>
      <th style="width:70px">Order</th>
      <th style="width:110px">Updated</th>
      <th style="width:170px"></th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($products as $product): ?>
    <tr>
      <td>
        <?php if (!empty($product['image'])): ?>
        <img src="<?= e(asset($product['image'])) ?>" alt="" width="44" height="44" style="object-fit:contain;background:#f7f8f6;border:1px solid #e2e5e8">
        <?php endif; ?>
      </td>
      <td>
        <strong><?= e($product['name']) ?></strong>
        <?php if (($product['subtitle'] ?? '') !== ''): ?>
        <div class="muted"><?= e($product['subtitle']) ?></div>
        <?php endif; ?>
        <div class="muted">/products/<?= e($product['slug']) ?></div>
      </td>
      <td><?= e(Categories::name((string) $product['category'])) ?></td>
      <td>
        <span class="badge <?= ($product['status'] ?? '') === 'published' ? 'badge-live' : 'badge-draft' ?>">
          <?= ($product['status'] ?? '') === 'published' ? 'Live' : 'Draft' ?>
        </span>
      </td>
      <td><?= (int) ($product['order'] ?? 0) ?></td>
      <td class="muted"><?= e($product['updated'] ?? '') ?></td>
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
<?php endif; ?>
