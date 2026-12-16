<?php
/** Everything inside <head>, shared by every page. $seo comes from Seo::. */
?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#23A455">
<title><?= e($seo['title']) ?></title>
<meta name="description" content="<?= e($seo['description']) ?>">
<?php if (!empty($seo['keywords'])): ?>
<meta name="keywords" content="<?= e($seo['keywords']) ?>">
<?php endif; ?>
<link rel="canonical" href="<?= e($seo['canonical']) ?>">
<link rel="alternate" type="application/json" href="<?= e(url('catalog.json')) ?>" title="SMR product catalog (JSON)">
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">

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

<link rel="shortcut icon" href="<?= e(asset('images/logo.png')) ?>">
<link rel="apple-touch-icon" href="<?= e(asset('images/logo.png')) ?>">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">

<?php foreach ($seo['jsonld'] as $schema): ?>
<script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endforeach; ?>
