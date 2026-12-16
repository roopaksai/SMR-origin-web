<?php
/**
 * Clean, machine-readable product catalog.
 *
 * AI assistants and search engines can read this feed instead of scraping HTML.
 * Only published products are exposed. No prices or invented data are added.
 */

declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: public, max-age=3600');

$host = 'https://' . CANONICAL_HOST . base_path();
$abs  = static function (string $path) use ($host): string {
    return $host . '/' . ltrim($path, '/');
};

$categories = [];
foreach (Categories::all() as $category) {
    $slug  = (string) ($category['slug'] ?? '');
    $count = Products::countIn($slug);
    if ($count === 0) {
        continue;
    }
    $categories[] = [
        'slug'         => $slug,
        'name'         => (string) ($category['name'] ?? ''),
        'product_count' => $count,
        'url'          => $abs('products?category=' . $slug),
    ];
}

$products = [];
foreach (Products::published() as $product) {
    $chemical = trim((string) ($product['chemical_name'] ?? ''));
    $category = (string) ($product['category'] ?? '');
    $products[] = [
        'name'           => (string) ($product['name'] ?? ''),
        'chemical_name'  => $chemical,
        'category'       => $category,
        'category_name'  => Categories::name($category),
        'url'            => $abs('products/' . ($product['slug'] ?? '')),
        'image'          => !empty($product['image']) ? $abs((string) $product['image']) : '',
        'label_image'    => !empty($product['label_image']) ? $abs((string) $product['label_image']) : '',
        'leaflet'        => !empty($product['leaflet']) ? $abs((string) $product['leaflet']) : '',
        'description'    => trim((string) ($product['description'] ?? '')),
    ];
}

$output = [
    'site' => [
        'name'        => Settings::get('company_name'),
        'brand'       => 'JAGATHI',
        'url'         => $abs(''),
        'description' => 'Manufacturer and supplier of pesticides, insecticides, fungicides, herbicides, plant growth regulators, biostimulants and fertilizers for Indian farmers.',
        'address'     => trim(
            Settings::get('address_line1') . ', ' . Settings::get('address_line2') . ', ' . Settings::get('address_line3')
        ),
        'phone'       => Settings::get('phone'),
        'email'       => Settings::get('email'),
        'products_url' => $abs('products'),
        'search_url'  => $abs('products') . '?q={query}',
    ],
    'generated'  => gmdate('c'),
    'counts'     => ['products' => count($products), 'categories' => count($categories)],
    'categories' => $categories,
    'products'   => $products,
];

echo json_encode($output, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), "\n";
