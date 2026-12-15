<?php
/**
 * @var array $product
 * @var array $errors
 * @var array $categories
 * @var bool  $isNew
 */
$isNew    = $isNew ?? true;
$errors   = $errors ?? [];
$action   = url('admin/product.php');
$value    = static fn(string $key, string $default = ''): string => (string) ($product[$key] ?? $default);
$error    = static fn(string $key): string => isset($errors[$key])
    ? '<div class="field-error">' . e($errors[$key]) . '</div>' : '';
$isErr    = static fn(string $key): string => isset($errors[$key]) ? ' has-error' : '';
$intro    = implode("\n\n", $product['intro'] ?? []);
$outro    = implode("\n\n", $product['outro'] ?? []);
$advantages = implode("\n", $product['advantages'] ?? []);
$crops    = implode(', ', $product['crops'] ?? []);
$composition = $product['composition'] ?? [];
?>
<h1><?= $isNew ? 'Add product' : 'Edit ' . e($value('name')) ?>
  <?php if (!$isNew): ?>
  <span class="badge <?= $value('status') === 'published' ? 'badge-live' : 'badge-draft' ?>" style="vertical-align:middle;margin-left:8px"><?= $value('status') === 'published' ? 'Live' : 'Draft' ?></span>
  <?php endif; ?>
</h1>
<p class="lead">
  <?php if ($isNew): ?>
  Fill in what you have. Saving as a draft keeps it off the website until you publish.
  <?php else: ?>
  Last updated <?= e($value('updated')) ?>. <a href="<?= e(url('products/' . $value('slug'))) ?>" target="_blank" rel="noopener">View on site &#8599;</a>
  <?php endif; ?>
</p>

<form method="post" action="<?= $action ?>" enctype="multipart/form-data">
  <?= Csrf::field() ?>
  <input type="hidden" name="original_slug" value="<?= e($value('slug')) ?>">
  <input type="hidden" name="current_image" value="<?= e($value('image')) ?>">
  <input type="hidden" name="created" value="<?= e($value('created')) ?>">

  <div class="card">
    <h2 style="margin-top:0">Basics</h2>

    <div class="row-2">
      <div class="<?= trim($isErr('name')) ?>">
        <label for="name">Product name *</label>
        <input type="text" id="name" name="name" value="<?= e($value('name')) ?>" required>
        <?= $error('name') ?>
      </div>
      <div>
        <label for="subtitle">Grade / subtitle <span class="hint">shown in brackets after the name</span></label>
        <input type="text" id="subtitle" name="subtitle" value="<?= e($value('subtitle')) ?>" placeholder="POTASSIUM NITRATE N-P-K 13-00-45">
      </div>
    </div>

    <div class="row-3">
      <div>
        <label for="slug">URL <span class="hint">/products/&hellip;</span></label>
        <input type="text" id="slug" name="slug" value="<?= e($value('slug')) ?>" placeholder="auto from name">
        <?= $error('slug') ?>
      </div>
      <div class="<?= trim($isErr('category')) ?>">
        <label for="category">Category *</label>
        <select id="category" name="category" required>
          <option value="">Choose…</option>
          <?php foreach ($categories as $slug => $label): ?>
          <option value="<?= e($slug) ?>" <?= $value('category') === $slug ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
        <?= $error('category') ?>
      </div>
      <div>
        <label for="order">Sort order</label>
        <input type="number" id="order" name="order" value="<?= e($value('order', '100')) ?>" step="10">
      </div>
    </div>

    <div class="row-2" style="margin-top:6px">
      <div>
        <label for="status">Status</label>
        <select id="status" name="status">
          <option value="draft"     <?= $value('status', 'draft') === 'draft' ? 'selected' : '' ?>>Draft — hidden from the website</option>
          <option value="published" <?= $value('status') === 'published' ? 'selected' : '' ?>>Published — live</option>
        </select>
      </div>
      <div>
        <label>Homepage</label>
        <label style="font-weight:400;margin-top:10px">
          <input type="checkbox" name="featured" value="1" <?= !empty($product['featured']) ? 'checked' : '' ?> style="width:auto">
          Show in the Featured Products carousel
        </label>
      </div>
    </div>
  </div>

  <div class="card">
    <h2 style="margin-top:0">Page content</h2>

    <label for="intro">Intro paragraphs <span class="hint">one paragraph per block, blank line between</span></label>
    <textarea id="intro" name="intro" rows="6"><?= e($intro) ?></textarea>

    <label for="advantages_title">Advantages heading</label>
    <input type="text" id="advantages_title" name="advantages_title" value="<?= e($value('advantages_title')) ?>" placeholder="Advantages of Jagathi - Emerald Potassium Nitrate (KNO3) 13-0-45 :">

    <label for="advantages">Bullet points <span class="hint">one per line</span></label>
    <textarea id="advantages" name="advantages" rows="6"><?= e($advantages) ?></textarea>

    <label for="crops">Crops <span class="hint">comma separated, appears as the last bullet</span></label>
    <input type="text" id="crops" name="crops" value="<?= e($crops) ?>" placeholder="Fruit trees, Vegetables, Cash crops">

    <label for="outro">Closing paragraphs <span class="hint">optional</span></label>
    <textarea id="outro" name="outro" rows="3"><?= e($outro) ?></textarea>
  </div>

  <div class="card">
    <h2 style="margin-top:0">Composition</h2>
    <p class="muted">Leave empty to hide the composition block on the page.</p>

    <div id="composition">
      <?php foreach ($composition as $row): ?>
      <div class="comp-row">
        <input type="text" name="parameter[]" value="<?= e($row['parameter']) ?>" placeholder="Nitrate Nitrogen (as NO3)">
        <input type="text" name="value[]" value="<?= e($row['value']) ?>" placeholder="13 % min">
        <button type="button" class="comp-remove" aria-label="Remove row">&times;</button>
      </div>
      <?php endforeach; ?>
    </div>

    <button type="button" class="btn btn-secondary btn-small" id="add-comp">+ Add row</button>
  </div>

  <div class="card">
    <h2 style="margin-top:0">Image</h2>

    <?php if ($value('image') !== ''): ?>
    <img class="thumb-preview" src="<?= e(asset($value('image'))) ?>" alt="">
    <?php endif; ?>

    <label for="image">Upload a new pack photo <span class="hint">JPG or PNG, up to 8 MB. Resized and converted automatically.</span></label>
    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
    <?= $error('image') ?>

    <label for="image_alt">Image description <span class="hint">describes the photo for screen readers and Google</span></label>
    <input type="text" id="image_alt" name="image_alt" value="<?= e($value('image_alt')) ?>" placeholder="EMERALD Potassium Nitrate 13-00-45 pack">
  </div>

  <div class="card">
    <h2 style="margin-top:0">Search engine listing</h2>
    <p class="muted">Leave blank and a sensible title and description are generated automatically.</p>

    <label for="seo_title">Meta title</label>
    <input type="text" id="seo_title" name="seo_title" value="<?= e($product['seo']['title'] ?? '') ?>" maxlength="70">

    <label for="seo_description">Meta description</label>
    <textarea id="seo_description" name="seo_description" rows="3" maxlength="170"><?= e($product['seo']['description'] ?? '') ?></textarea>
  </div>

  <div class="actions">
    <button type="submit" class="btn">Save product</button>
    <a class="btn btn-secondary" href="<?= e(url('admin/')) ?>">Cancel</a>
  </div>
</form>

<script>
(function () {
    var box = document.getElementById('composition');
    var add = document.getElementById('add-comp');

    add.addEventListener('click', function () {
        var row = document.createElement('div');
        row.className = 'comp-row';
        row.innerHTML = '<input type="text" name="parameter[]" placeholder="Parameter">' +
                        '<input type="text" name="value[]" placeholder="Value">' +
                        '<button type="button" class="comp-remove" aria-label="Remove row">&times;</button>';
        box.appendChild(row);
    });

    box.addEventListener('click', function (event) {
        if (event.target.classList.contains('comp-remove')) {
            event.target.closest('.comp-row').remove();
        }
    });
})();
</script>
