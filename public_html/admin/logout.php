<?php
/** Sign out. POST only, so a link cannot log the owner out. */

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && Csrf::check($_POST['_token'] ?? null)) {
    Auth::logout();
}

header('Location: ' . url('admin/login.php'), true, 302);
exit;
