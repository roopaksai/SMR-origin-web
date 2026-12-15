<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title><?= e($title ?? 'Admin') ?> · SMR Admin</title>
<link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body>
<header class="admin-bar">
  <a class="admin-bar-brand" href="<?= e(url('admin/')) ?>">SMR <span>Admin</span></a>
  <nav class="admin-bar-nav">
    <a href="<?= e(url('')) ?>" target="_blank" rel="noopener">View site &#8599;</a>
    <span class="admin-bar-user"><?= e(Auth::user()) ?></span>
    <form method="post" action="<?= e(url('admin/logout.php')) ?>" class="inline">
      <?= Csrf::field() ?>
      <button type="submit" class="link-button">Sign out</button>
    </form>
  </nav>
</header>

<div class="admin-shell">
  <nav class="admin-side">
    <?php
    $current = basename($_SERVER['SCRIPT_NAME'] ?? '');
    if ($current === 'product.php') {
        $current = 'index.php';
    }
    $items = [
        'index.php'      => 'Products',
        'categories.php' => 'Categories',
        'enquiries.php'  => 'Enquiries',
        'settings.php'   => 'Site settings',
        'password.php'   => 'Password',
        'tools.php'      => 'Health check',
    ];
    foreach ($items as $file => $label):
        $active = $current === $file ? ' class="active"' : '';
    ?>
    <a href="<?= e(url('admin/' . $file)) ?>"<?= $active ?>><?= e($label) ?></a>
    <?php endforeach; ?>
  </nav>

  <main class="admin-main">
    <?php foreach (Flash::take() as $flash): ?>
    <div class="note note-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
    <?php endforeach; ?>
    <?= $content ?>
  </main>
</div>
</body>
</html>
