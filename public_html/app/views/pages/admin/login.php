<?php /** @var bool $failed */ $failed = $failed ?? false; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title>Sign in · SMR Admin</title>
<link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body>
<div class="login-wrap">
  <h1>SMR Admin</h1>
  <p class="muted">Sign in to manage products and site content.</p>

  <?php if ($failed): ?>
  <div class="note note-error">Wrong username or password.</div>
  <?php endif; ?>

  <form method="post" action="<?= e(url('admin/login.php')) ?>">
    <?= Csrf::field() ?>
    <label for="username">Username</label>
    <input type="text" id="username" name="username" required autocomplete="username" autofocus>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required autocomplete="current-password">

    <div class="actions"><button type="submit" class="btn">Sign in</button></div>
  </form>
</div>
</body>
</html>
