<?php
/** Product listing, optionally filtered by category: /products?category=slug */

declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

$category = isset($_GET['category']) ? trim((string) $_GET['category']) : null;
$category = $category === '' ? null : $category;

if ($category !== null && Categories::find($category) === null) {
    abort_404();
}

View::render('products', [
    'seo'            => Seo::forPage('products', $category === null
        ? null
        : Categories::name($category) . ' | SMR Agro Nutrients'),
    'products'       => Products::published($category),
    'activeCategory' => $category,
]);
