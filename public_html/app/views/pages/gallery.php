<?php
/**
 * Both galleries read a folder, so dropping a new photo into
 * images/img_gal/<folder>/ makes it appear — no markup to edit.
 * Thumbs in _thumbs/ keep the grid light; app/tools/make-thumbs.php builds them.
 *
 * @var string $folder   e.g. images/img_gal/opening
 * @var string $heading  page heading
 * @var string $crumb    breadcrumb label
 * @var string $lead     small title above the grid
 */
$heading = $heading ?? 'Image Gallery';
$crumb   = $crumb ?? 'Gallery';
$lead    = $lead ?? 'NEW FACTORY';

$paths = glob(WEB_ROOT . '/' . $folder . '/*.{jpg,jpeg,png,JPG,JPEG,PNG}', GLOB_BRACE) ?: [];
$paths = array_values(array_filter($paths, static fn(string $p): bool => !str_contains(basename($p), '.psd')));
natsort($paths);

$thumbDir = dirname($folder) . '/_thumbs/' . basename($folder) . '/';
$isEvents = $folder === 'images/img_gal/events';
?>
<section class="page-head">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb">
      <a href="<?= e(url('')) ?>">Home</a>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
      <?php if ($crumb !== 'Gallery'): ?>
      <a href="<?= e(url('gallery')) ?>">Gallery</a>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
      <?php endif; ?>
      <span aria-current="page"><?= e($crumb === 'Gallery' ? 'Image Gallery' : $crumb) ?></span>
    </nav>

    <h1><?= e($heading) ?></h1>
    <p><?= $isEvents ? 'Photographs from dealer and farmer events.' : 'Photographs of the SMR Agro Nutrients factory at Waddepalli.' ?></p>

    <ul class="chips" style="margin-top:22px">
      <li><a class="chip <?= $isEvents ? '' : 'is-current' ?>" href="<?= e(url('gallery')) ?>">Image Gallery</a></li>
      <li><a class="chip <?= $isEvents ? 'is-current' : '' ?>" href="<?= e(url('gallery/events')) ?>">Event Gallery</a></li>
    </ul>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if ($paths === []): ?>
    <div class="empty">
      <h2>No photos here yet</h2>
      <p>Add images to <?= e($folder) ?> and they appear automatically.</p>
    </div>
    <?php else: ?>
    <div class="gallery-grid" id="gallery">
      <?php foreach ($paths as $index => $path): ?>
      <?php
      $file    = basename($path);
      $stem    = pathinfo($file, PATHINFO_FILENAME);
      $thumb   = WEB_ROOT . '/' . $thumbDir . $stem . '.webp';
      $preview = is_file($thumb) ? url($thumbDir . $stem . '.webp') : url($folder . '/' . $file);
      $caption = $lead . ' ' . str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
      ?>
      <a class="gallery-item" href="<?= e(url($folder . '/' . $file)) ?>" data-caption="<?= e($caption) ?>">
        <img src="<?= e($preview) ?>" alt="<?= e($lead . ' - SMR Agro Nutrients photo ' . ($index + 1)) ?>" loading="lazy" decoding="async">
        <span class="gallery-item__cap"><?= e($caption) ?></span>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
