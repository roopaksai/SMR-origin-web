<?php
/** Change the admin password. */

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
Auth::require();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::check($_POST['_token'] ?? null)) {
        $errors['current'] = 'That request expired. Try again.';
    } else {
        $errors = Auth::changePassword(
            (string) ($_POST['current'] ?? ''),
            (string) ($_POST['new'] ?? ''),
            (string) ($_POST['confirm'] ?? '')
        );

        if ($errors === []) {
            Flash::set('success', 'Password updated.');
            header('Location: ' . url('admin/password.php'), true, 302);
            exit;
        }
    }
}

View::render('admin/password', [
    'title'  => 'Change password',
    'errors' => $errors,
], 'admin');
