<?php
/**
 * Simplified product form: only the fields the site actually uses.
 *
 * @var array $product
 * @var array $errors
 * @var array $categories
 * @var bool  $isNew
 */
$isNew  = $isNew ?? true;
$errors = $errors ?? [];
$action = url('admin/product.php');
$value  = static fn(string $key, string $default = ''): string => (string) ($product[$key] ?? $default);
$error  = static fn(string $key): string => isset($errors[$key])
    ? '<div class="field-error">' . e($errors[$key]) . '</div>' : '';
$isErr  = static fn(string $key): string => isset($errors[$key]) ? ' has-error' : '';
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

<form method="post" action="<?= e($action) ?>" enctype="multipart/form-data">
  <?= Csrf::field() ?>
  <input type="hidden" name="original_slug" value="<?= e($value('slug')) ?>">
  <input type="hidden" name="created" value="<?= e($value('created')) ?>">
  <input type="hidden" name="current_image" value="<?= e($value('image')) ?>">
  <input type="hidden" name="current_label_image" value="<?= e($value('label_image')) ?>">
  <input type="hidden" name="current_leaflet" value="<?= e($value('leaflet')) ?>">

  <div class="card">
    <h2 style="margin-top:0">Product details</h2>

    <div class="row-2">
      <div class="<?= trim($isErr('name')) ?>">
        <label for="name">Product name *</label>
        <input type="text" id="name" name="name" value="<?= e($value('name')) ?>" required>
        <?= $error('name') ?>
      </div>
      <div>
        <label for="chemical_name">Chemical composition</label>
        <input type="text" id="chemical_name" name="chemical_name" value="<?= e($value('chemical_name')) ?>" placeholder="e.g. Acetamiprid 20% S.P">
      </div>
    </div>

    <div class="row-3">
      <div>
        <label for="slug">URL <span class="hint">/products/&hellip;</span></label>
        <input type="text" id="slug" name="slug" value="<?= e($value('slug')) ?>" placeholder="auto from name">
        <?= $error('slug') ?>
      </div>
      <div class="<?= trim($isErr('category')) ?>">
        <label for="category">Type / category *</label>
        <select id="category" name="category" required>
          <option value="">Choose&hellip;</option>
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
          <option value="draft"     <?= $value('status', 'draft') === 'draft' ? 'selected' : '' ?>>Draft &mdash; hidden from the website</option>
          <option value="published" <?= $value('status') === 'published' ? 'selected' : '' ?>>Published &mdash; live</option>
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
    <h2 style="margin-top:0">Description <span class="hint">optional</span></h2>
    <label for="description">Product description</label>
    <textarea id="description" name="description" rows="6" placeholder="Short overview of the product. Leave blank if you do not have one."><?= e($value('description')) ?></textarea>
  </div>

  <div class="card">
    <h2 style="margin-top:0">Product images</h2>
    <p class="muted">The main image is shown first. The label image appears as a small thumbnail and can be clicked to view it enlarged.</p>

    <div class="row-2">
      <div>
        <label for="image">Main product image</label>
        <?php if ($value('image') !== ''): ?>
        <div><img class="thumb-preview" src="<?= e(asset($value('image'))) ?>" alt=""></div>
        <?php endif; ?>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
        <?= $error('image') ?>
      </div>
      <div>
        <label for="label_image">Label image <span class="hint">optional</span></label>
        <?php if ($value('label_image') !== ''): ?>
        <div><img class="thumb-preview" src="<?= e(asset($value('label_image'))) ?>" alt=""></div>
        <?php endif; ?>
        <input type="file" id="label_image" name="label_image" accept="image/jpeg,image/png,image/webp,image/gif">
        <?= $error('label_image') ?>
      </div>
    </div>

    <label for="image_alt">Image description <span class="hint">for screen readers and Google</span></label>
    <input type="text" id="image_alt" name="image_alt" value="<?= e($value('image_alt')) ?>" placeholder="Product name and pack">
  </div>

  <div class="card">
    <h2 style="margin-top:0">Leaflet <span class="hint">optional</span></h2>
    <p class="muted">Upload a PDF. A &ldquo;View leaflet&rdquo; button is shown on the product page only when a leaflet exists.</p>
    <?php if ($value('leaflet') !== ''): ?>
    <p><a href="<?= e(asset($value('leaflet'))) ?>" target="_blank" rel="noopener">Current leaflet &#8599;</a></p>
    <?php endif; ?>
    <input type="file" id="leaflet" name="leaflet" accept="application/pdf">
    <?= $error('leaflet') ?>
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
