<?php
/** Create, edit and delete one product using the simplified catalog schema. */

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
Auth::require();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    if (!Csrf::check($_POST['_token'] ?? null)) {
        Flash::set('error', 'That request expired. Try again.');
    } elseif (Products::delete((string) $_POST['delete'])) {
        Flash::set('success', 'Product deleted.');
    } else {
        Flash::set('error', 'That product could not be found.');
    }

    header('Location: ' . url('admin/'), true, 302);
    exit;
}

$slug    = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';
$product = $slug !== '' ? (Products::find($slug) ?? []) : [];
$isNew   = $product === [];
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::check($_POST['_token'] ?? null)) {
        Flash::set('error', 'That request expired. Please submit the form again.');
        header('Location: ' . url('admin/product.php'), true, 302);
        exit;
    }

    $input = [
        'slug'          => (string) ($_POST['slug'] ?? ''),
        'original_slug' => (string) ($_POST['original_slug'] ?? ''),
        'name'          => (string) ($_POST['name'] ?? ''),
        'chemical_name' => (string) ($_POST['chemical_name'] ?? ''),
        'category'      => (string) ($_POST['category'] ?? ''),
        'status'        => (string) ($_POST['status'] ?? 'draft'),
        'featured'      => !empty($_POST['featured']),
        'order'         => (int) ($_POST['order'] ?? 100),
        'image'         => (string) ($_POST['current_image'] ?? ''),
        'label_image'   => (string) ($_POST['current_label_image'] ?? ''),
        'leaflet'       => (string) ($_POST['current_leaflet'] ?? ''),
        'image_alt'     => (string) ($_POST['image_alt'] ?? ''),
        'description'   => (string) ($_POST['description'] ?? ''),
        'seo'           => [
            'title'       => (string) ($_POST['seo_title'] ?? ''),
            'description' => (string) ($_POST['seo_description'] ?? ''),
        ],
        'created'       => (string) ($_POST['created'] ?? ''),
    ];

    $uploadBase = (string) ($_POST['slug'] ?: $_POST['name']);

    if (!empty($_FILES['image']['name'])) {
        $upload = Upload::imageVariant($_FILES['image'], $uploadBase, 'main');
        if (isset($upload['error'])) {
            $errors['image'] = $upload['error'];
        } else {
            $input['image'] = $upload['image'] ?? $input['image'];
        }
    }

    if (!empty($_FILES['label_image']['name'])) {
        $upload = Upload::imageVariant($_FILES['label_image'], $uploadBase, 'label');
        if (isset($upload['error'])) {
            $errors['label_image'] = $upload['error'];
        } else {
            $input['label_image'] = $upload['image'] ?? $input['label_image'];
        }
    }

    if (!empty($_FILES['leaflet']['name'])) {
        $upload = Upload::pdf($_FILES['leaflet'], $uploadBase);
        if (isset($upload['error'])) {
            $errors['leaflet'] = $upload['error'];
        } else {
            $input['leaflet'] = $upload['file'] ?? $input['leaflet'];
        }
    }

    if ($errors === []) {
        $errors = Products::save($input);
    }

    if ($errors === []) {
        Flash::set('success', $input['name'] . ' saved.');
        header('Location: ' . url('admin/'), true, 302);
        exit;
    }

    $isNew   = ($input['original_slug'] ?? '') === '';
    $product = $input;   // keep what the person typed
}

View::render('admin/product-form', [
    'title'      => $isNew ? 'Add product' : 'Edit product',
    'product'    => $product,
    'errors'     => $errors,
    'categories' => Categories::options(),
    'isNew'      => $isNew,
], 'admin');
