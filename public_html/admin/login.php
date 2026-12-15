<?php
/** Admin sign-in. */

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

if (Auth::check()) {
    header('Location: ' . url('admin/'), true, 302);
    exit;
}

$failed = false;
$values = ['username' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['username'] = trim((string) ($_POST['username'] ?? ''));

    if (!Csrf::check($_POST['_token'] ?? null)) {
        $failed = true;
    } elseif (Auth::attempt($values['username'], (string) ($_POST['password'] ?? ''))) {
        header('Location: ' . url('admin/'), true, 302);
        exit;
    } else {
        $failed = true;
    }
}

View::plain('admin/login', ['failed' => $failed, 'values' => $values]);
