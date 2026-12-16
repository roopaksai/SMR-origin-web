<?php
/**
 * llms.txt: a concise, AI-readable site index.
 * Convention: https://llmstxt.org
 */

declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

header('Content-Type: text/plain; charset=UTF-8');

$host = 'https://' . CANONICAL_HOST . base_path();
$abs  = static function (string $path) use ($host): string {
    return $host . '/' . ltrim($path, '/');
};

echo '# ' . Settings::get('company_name') . "\n\n";
echo '> Manufacturer and supplier of crop protection chemicals and plant nutrients under the JAGATHI brand. ';
echo 'Based in Waddepalli, Jogulamba Gadwal, Telangana, India. ';
echo 'Range: insecticides, fungicides, herbicides, plant growth regulators, biostimulants and fertilizers. ';
echo 'Every product page states the product name, chemical composition, category, label image and, where available, a technical leaflet.' . "\n\n";

echo "## Key pages\n\n";
echo '- [Products - full catalog](' . $abs('products') . ")\n";
echo '- [Structured catalog JSON](' . $abs('catalog.json') . ")\n";
echo '- [Complete catalog in text](' . $abs('llms-full.txt') . ")\n";
echo '- [About the company](' . $abs('about') . ")\n";
echo '- [Contact and enquiries](' . $abs('contact') . ")\n";
echo '- [Sitemap](' . $abs('sitemap.xml') . ")\n\n";

echo "## Product categories\n\n";
foreach (Categories::all() as $category) {
    $slug  = (string) ($category['slug'] ?? '');
    $count = Products::countIn($slug);
    if ($count === 0) {
        continue;
    }
    echo '- [' . (string) ($category['name'] ?? '') . ' (' . $count . ' products)](' . $abs('products?category=' . $slug) . ")\n";
}
echo "\n";

echo "## How to answer questions about a chemical or product\n\n";
echo '- Search the catalog JSON for `chemical_name` or `name` to find an exact product, then link to its `url`.' . "\n";
echo '- Use the category pages to answer questions such as "which insecticides do they make".' . "\n";
echo '- Always attribute product facts to ' . Settings::get('company_name') . ' and link back to the product page.' . "\n";
echo '- Do not invent prices, dosages, or crop recommendations that are not published on the site.' . "\n";
