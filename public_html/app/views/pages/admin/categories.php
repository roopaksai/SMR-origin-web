<?php
/**
 * @var array  $categories
 * @var array  $editing   category being edited, or []
 * @var array  $errors
 */
$errors  = $errors ?? [];
$editing = $editing ?? [];
$val     = static fn(string $k, string $d = ''): string => (string) ($editing[$k] ?? $d);
?>
<h1>Categories</h1>
<p class="lead">These drive the Products menu, the category filter and the footer list.</p>

<?php if ($editing !== []): ?>
<div class="card">
  <h2 style="margin-top:0">Edit “<?= e($val('name')) ?>”</h2>
  <form method="post" action="<?= e(url('admin/categories.php')) ?>">
    <?= Csrf::field() ?>
    <input type="hidden" name="original_slug" value="<?= e($val('slug')) ?>">
    <div class="row-3">
      <div>
        <label for="c-name">Name</label>
        <input type="text" id="c-name" name="name" value="<?= e($val('name')) ?>" required>
        <?php if (isset($errors['name'])): ?><div class="field-error"><?= e($errors['name']) ?></div><?php endif; ?>
      </div>
      <div>
        <label for="c-slug">URL key</label>
        <input type="text" id="c-slug" name="slug" value="<?= e($val('slug')) ?>">
        <?php if (isset($errors['slug'])): ?><div class="field-error"><?= e($errors['slug']) ?></div><?php endif; ?>
      </div>
      <div>
        <label for="c-order">Sort order</label>
        <input type="number" id="c-order" name="order" value="<?= e($val('order', '100')) ?>" step="10">
      </div>
    </div>
    <div class="actions">
      <button type="submit" class="btn">Save category</button>
      <a class="btn btn-secondary" href="<?= e(url('admin/categories.php')) ?>">Cancel</a>
    </div>
  </form>
</div>
<?php else: ?>
<div class="card">
  <h2 style="margin-top:0">Add a category</h2>
  <form method="post" action="<?= e(url('admin/categories.php')) ?>">
    <?= Csrf::field() ?>
    <div class="row-3">
      <div>
        <label for="n-name">Name</label>
        <input type="text" id="n-name" name="name" value="" required placeholder="ORGANIC PRODUCTS">
        <?php if (isset($errors['name'])): ?><div class="field-error"><?= e($errors['name']) ?></div><?php endif; ?>
      </div>
      <div>
        <label for="n-slug">URL key</label>
        <input type="text" id="n-slug" name="slug" value="" placeholder="auto from name">
        <?php if (isset($errors['slug'])): ?><div class="field-error"><?= e($errors['slug']) ?></div><?php endif; ?>
      </div>
      <div>
        <label for="n-order">Sort order</label>
        <input type="number" id="n-order" name="order" value="100" step="10">
      </div>
    </div>
    <div class="actions"><button type="submit" class="btn">Add category</button></div>
  </form>
</div>
<?php endif; ?>

<div class="table-wrap">
<table class="grid">
  <thead>
    <tr>
      <th>Name</th>
      <th style="width:200px">URL key</th>
      <th style="width:90px">Order</th>
      <th style="width:90px">Products</th>
      <th style="width:160px"></th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($categories as $category): ?>
    <?php $used = Products::countIn((string) $category['slug']); ?>
    <tr>
      <td><strong><?= e($category['name']) ?></strong></td>
      <td class="muted"><?= e($category['slug']) ?></td>
      <td><?= (int) $category['order'] ?></td>
      <td><?= $used ?></td>
      <td style="text-align:right;white-space:nowrap">
        <a class="btn btn-secondary btn-small" href="<?= e(url('admin/categories.php?slug=' . urlencode((string) $category['slug']))) ?>">Edit</a>
        <form method="post" action="<?= e(url('admin/categories.php')) ?>" class="inline-form" onsubmit="return confirm('Delete this category?');">
          <?= Csrf::field() ?>
          <input type="hidden" name="delete" value="<?= e($category['slug']) ?>">
          <button type="submit" class="btn btn-danger btn-small" <?= $used > 0 ? 'disabled title="Move or delete its products first"' : '' ?>>Delete</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>
