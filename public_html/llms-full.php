<?php
/**
 * llms-full.txt: the entire published catalog as plain, citable text.
 * Generated from the same JSON the website uses, so it never goes stale.
 */

declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

header('Content-Type: text/plain; charset=UTF-8');

$host = 'https://' . CANONICAL_HOST . base_path();
$abs  = static function (string $path) use ($host): string {
    return $host . '/' . ltrim($path, '/');
};

echo '# ' . Settings::get('company_name') . ' - full product catalog' . "\n\n";
echo 'Brand: JAGATHI. Location: Waddepalli, Jogulamba Gadwal, Telangana, India. ';
echo 'Phone: ' . Settings::get('phone') . '. Email: ' . Settings::get('email') . "\n\n";

foreach (Categories::all() as $category) {
    $slug     = (string) ($category['slug'] ?? '');
    $products = Products::published($slug);
    if ($products === []) {
        continue;
    }

    echo '## ' . (string) ($category['name'] ?? '') . ' (' . count($products) . ' products)' . "\n";
    echo 'Category page: ' . $abs('products?category=' . $slug) . "\n\n";

    foreach ($products as $product) {
        $name     = trim((string) ($product['name'] ?? ''));
        $chemical = trim((string) ($product['chemical_name'] ?? ''));
        $page     = $abs('products/' . ($product['slug'] ?? ''));

        echo '### ' . $name . ($chemical !== '' ? ' - ' . $chemical : '') . "\n";
        echo 'Product type: ' . (string) ($category['name'] ?? '') . "\n";
        echo 'Chemical composition: ' . ($chemical !== '' ? $chemical : 'Not published; contact the manufacturer.') . "\n";
        echo 'Product page: ' . $page . "\n";
        if (!empty($product['leaflet'])) {
            echo 'Technical leaflet: ' . $abs((string) $product['leaflet']) . "\n";
        }
        $description = trim((string) ($product['description'] ?? ''));
        if ($description !== '') {
            echo 'Description: ' . preg_replace('/\s+/', ' ', $description) . "\n";
        }
        echo "\n";
    }
}

echo '---' . "\n";
echo 'Source of truth: ' . $abs('catalog.json') . "\n";
