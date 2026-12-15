<!doctype html>
<html lang="en">
<head>
<?php require APP_ROOT . '/views/partials/head.php'; ?>
</head>
<body>
<div class="site_wrapper">
<?php require APP_ROOT . '/views/partials/header.php'; ?>

<?= $content ?>

<div class="clearfix"></div>
<?php require APP_ROOT . '/views/partials/footer.php'; ?>
<a href="#" class="scrollup"></a>
</div>

<?php require APP_ROOT . '/views/partials/scripts.php'; ?>
</body>
</html>
