<?php
/**
 * sitemap.xml is generated from the data on every request, so it can never
 * go stale after a product is added in the admin panel.
 */

declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

header('Content-Type: application/xml; charset=UTF-8');

$host = 'https://' . CANONICAL_HOST . base_path();

$pages = [
    ['',                null],
    ['products',        null],
    ['about',           null],
    ['gallery',         null],
    ['gallery/events',  null],
    ['contact',         null],
    ['llms.txt',        null],
    ['catalog.json',    null],
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

$line = static function (string $path, ?string $lastmod, string $priority) use ($host): void {
    echo '  <url>' . "\n";
    echo '    <loc>' . e($host . '/' . ltrim($path, '/')) . '</loc>' . "\n";
    if ($lastmod !== null) {
        echo '    <lastmod>' . e($lastmod) . '</lastmod>' . "\n";
    }
    echo '    <priority>' . $priority . '</priority>' . "\n";
    echo '  </url>' . "\n";
};

foreach ($pages as $i => [$path]) {
    $line($path, null, $i === 0 ? '1.0' : '0.8');
}

// Category pages: /products?category=insecticides, etc.
foreach (Categories::all() as $category) {
    if (Products::countIn((string) $category['slug']) === 0) {
        continue;
    }
    $line('products?category=' . $category['slug'], null, '0.6');
}

foreach (Products::published() as $product) {
    $line('products/' . $product['slug'], $product['updated'] ?? null, '0.7');
}

echo '</urlset>' . "\n";
