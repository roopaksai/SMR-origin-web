<?php
/** Everything inside <head>, shared by every page. $seo comes from Seo::. */
$styles = $styles ?? [];
?>
<meta charset="utf-8">
<title><?= e($seo['title']) ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?= e($seo['description']) ?>">
<link rel="canonical" href="<?= e($seo['canonical']) ?>">

<meta property="og:type" content="<?= e($seo['type']) ?>">
<meta property="og:site_name" content="SMR Agro Nutrients">
<meta property="og:title" content="<?= e($seo['title']) ?>">
<meta property="og:description" content="<?= e($seo['description']) ?>">
<meta property="og:url" content="<?= e($seo['canonical']) ?>">
<meta property="og:image" content="<?= e($seo['image']) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($seo['title']) ?>">
<meta name="twitter:description" content="<?= e($seo['description']) ?>">
<meta name="twitter:image" content="<?= e($seo['image']) ?>">

<link rel="shortcut icon" href="<?= e(asset('images/logo01.jpg')) ?>">
<link rel="apple-touch-icon" href="<?= e(asset('images/logo01.jpg')) ?>">

<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800|Roboto:300,400,500,700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="<?= e(asset('js/bootstrap/bootstrap.min.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('js/mainmenu/menu.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/default.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/shortcodes.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/font-awesome/css/font-awesome.min.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/responsive-leyouts.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/colors/green.css')) ?>">
<?php foreach ($styles as $sheet): ?>
<link rel="stylesheet" href="<?= e(asset($sheet)) ?>">
<?php endforeach; ?>
<link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">

<?php foreach ($seo['jsonld'] as $schema): ?>
<script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endforeach; ?>
