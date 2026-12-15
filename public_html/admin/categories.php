<?php
/** Add, rename, reorder and delete categories. */

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
Auth::require();

$errors  = [];
$editing = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::check($_POST['_token'] ?? null)) {
        Flash::set('error', 'That request expired. Try again.');
        header('Location: ' . url('admin/categories.php'), true, 302);
        exit;
    }

    if (isset($_POST['delete'])) {
        if (Categories::delete((string) $_POST['delete'])) {
            Flash::set('success', 'Category deleted.');
        } else {
            Flash::set('error', 'Move or delete the products in this category first.');
        }
        header('Location: ' . url('admin/categories.php'), true, 302);
        exit;
    }

    $errors = Categories::save($_POST);

    if ($errors === []) {
        Flash::set('success', 'Category saved.');
        header('Location: ' . url('admin/categories.php'), true, 302);
        exit;
    }

    $editing = $_POST;
}

if ($editing === [] && isset($_GET['slug'])) {
    $editing = Categories::find((string) $_GET['slug']) ?? [];
}

View::render('admin/categories', [
    'title'      => 'Categories',
    'categories' => Categories::all(),
    'editing'    => $editing,
    'errors'     => $errors,
], 'admin');
