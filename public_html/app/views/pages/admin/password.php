<?php /** @var array $errors */ $errors = $errors ?? []; ?>
<h1>Change password</h1>
<p class="lead">Use at least 10 characters. You stay signed in after changing it.</p>

<div class="card" style="max-width:520px">
  <form method="post" action="<?= e(url('admin/password.php')) ?>">
    <?= Csrf::field() ?>

    <label for="current">Current password</label>
    <input type="password" id="current" name="current" required autocomplete="current-password">
    <?php if (isset($errors['current'])): ?><div class="field-error"><?= e($errors['current']) ?></div><?php endif; ?>

    <label for="new">New password</label>
    <input type="password" id="new" name="new" required autocomplete="new-password">
    <?php if (isset($errors['new'])): ?><div class="field-error"><?= e($errors['new']) ?></div><?php endif; ?>

    <label for="confirm">Repeat new password</label>
    <input type="password" id="confirm" name="confirm" required autocomplete="new-password">
    <?php if (isset($errors['confirm'])): ?><div class="field-error"><?= e($errors['confirm']) ?></div><?php endif; ?>

    <div class="actions"><button type="submit" class="btn">Update password</button></div>
  </form>
</div>
