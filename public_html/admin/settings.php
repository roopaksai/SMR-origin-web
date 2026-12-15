<?php
/** Site-wide contact details and social links. */

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
Auth::require();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::check($_POST['_token'] ?? null)) {
        Flash::set('error', 'That request expired. Try again.');
    } else {
        Settings::save($_POST);
        Flash::set('success', 'Settings saved. Every page now shows the new details.');
    }

    header('Location: ' . url('admin/settings.php'), true, 302);
    exit;
}

View::render('admin/settings', [
    'title'  => 'Site settings',
    'values' => Settings::all(),
], 'admin');
