<?php
/**
 * Both galleries read a folder, so dropping a new photo into
 * images/img_gal/<folder>/ makes it appear — no markup to edit.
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
?>
<section>
  <div class="pagenation-holder">
    <div class="container">
      <div class="row">
        <div class="col-md-6"><h1 class="h4"><?= e($heading) ?></h1></div>
        <div class="col-md-6 text-right">
          <div class="pagenation_links">
            <a href="<?= e(url('')) ?>">Home</a><i> / </i><?= $crumb !== 'Gallery' ? '<a href="' . e(url('gallery')) . '">Gallery</a><i> / </i>' : '' ?><?= e($crumb) ?>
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
      <div class="col-sm-12 text-left nopadding">
        <h2 class="section-title-small dark uppercase oswald"><?= e($lead) ?></h2>
        <div class="title-line-3 dark"></div>
      </div>
      <div class="clearfix"></div>

      <div class="demo-full-width">
        <div id="grid-container" class="cbp">
          <?php foreach ($paths as $path): ?>
          <?php
          $file = basename($path);
          $src  = url($folder . '/' . $file);
          ?>
          <div class="cbp-item web-design">
            <a href="<?= e($src) ?>" class="cbp-caption cbp-lightbox" data-title="<?= e($lead) ?><br>SMR">
              <div class="cbp-caption-defaultWrap">
                <img src="<?= e($src) ?>" alt="<?= e($lead . ' - ' . pathinfo($file, PATHINFO_FILENAME)) ?>" loading="lazy">
              </div>
              <div class="cbp-caption-activeWrap">
                <div class="cbp-l-caption-alignLeft">
                  <div class="cbp-l-caption-body">
                    <div class="cbp-l-caption-title"><?= e($lead) ?></div>
                    <div class="cbp-l-caption-desc">SMR</div>
                  </div>
                </div>
              </div>
            </a>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
<div class="clearfix"></div>
