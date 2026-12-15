<!doctype html>
<html lang="en">
<head>
<?php require APP_ROOT . '/views/partials/head.php'; ?>
</head>
<body>
<?php require APP_ROOT . '/views/partials/header.php'; ?>

<main id="main">
<?= $content ?>
</main>

<?php require APP_ROOT . '/views/partials/footer.php'; ?>
<script src="<?= e(asset('js/site.js')) ?>" defer></script>
</body>
</html>
