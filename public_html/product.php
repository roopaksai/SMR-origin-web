<?php
/**
 * The single product template. Every fertilizer is one JSON record rendered
 * through this file — /products/noble, /products/emerald, and so on.
 */

declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

$slug    = trim((string) ($_GET['slug'] ?? ''));
$product = $slug === '' ? null : Products::findPublished($slug);

if ($product === null) {
    abort_404();
}

View::render('product', [
    'seo'     => Seo::forProduct($product),
    'product' => $product,
]);
