<?php
/** Create, edit and delete one product. */

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
Auth::require();

/** Blank-line separated paragraphs. */
$paragraphs = static function (string $text): array {
    $parts = preg_split('/\R\s*\R/', trim($text)) ?: [];

    return array_values(array_filter(array_map('trim', $parts), static fn(string $p): bool => $p !== ''));
};

/** One item per line. */
$bullets = static function (string $text): array {
    $parts = preg_split('/\R/', trim($text)) ?: [];

    return array_values(array_filter(array_map('trim', $parts), static fn(string $p): bool => $p !== ''));
};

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

    $composition = [];
    $parameters  = (array) ($_POST['parameter'] ?? []);
    $values      = (array) ($_POST['value'] ?? []);
    foreach ($parameters as $i => $parameter) {
        $composition[] = [
            'parameter' => (string) $parameter,
            'value'     => (string) ($values[$i] ?? ''),
        ];
    }

    $image = trim((string) ($_POST['current_image'] ?? ''));

    if (!empty($_FILES['image']['name'])) {
        $upload = Upload::image($_FILES['image'], (string) ($_POST['slug'] ?: $_POST['name']));
        if (isset($upload['error'])) {
            $errors['image'] = $upload['error'];
        } else {
            $image = $upload['image'] ?? $image;
        }
    }

    $input = [
        'slug'             => (string) ($_POST['slug'] ?? ''),
        'original_slug'    => (string) ($_POST['original_slug'] ?? ''),
        'name'             => (string) ($_POST['name'] ?? ''),
        'subtitle'         => (string) ($_POST['subtitle'] ?? ''),
        'category'         => (string) ($_POST['category'] ?? ''),
        'status'           => (string) ($_POST['status'] ?? 'draft'),
        'featured'         => !empty($_POST['featured']),
        'order'            => (int) ($_POST['order'] ?? 100),
        'image'            => $image,
        'image_alt'        => (string) ($_POST['image_alt'] ?? ''),
        'intro'            => $paragraphs((string) ($_POST['intro'] ?? '')),
        'advantages_title' => (string) ($_POST['advantages_title'] ?? ''),
        'advantages'       => $bullets((string) ($_POST['advantages'] ?? '')),
        'crops'            => array_values(array_filter(array_map('trim', explode(',', (string) ($_POST['crops'] ?? ''))))),
        'outro'            => $paragraphs((string) ($_POST['outro'] ?? '')),
        'composition'      => $composition,
        'seo'              => [
            'title'       => (string) ($_POST['seo_title'] ?? ''),
            'description' => (string) ($_POST['seo_description'] ?? ''),
        ],
        'created'          => (string) ($_POST['created'] ?? ''),
    ];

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
