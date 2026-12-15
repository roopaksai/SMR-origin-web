<?php
/**
 * One-off migration: existing product .html pages  ->  app/data/products.json
 *
 * Run from the command line:
 *     .tools\php\php.exe public_html\app\tools\migrate-products.php
 *
 * It does not touch any HTML file; it only reads them and writes products.json.
 * Kept in the repo so the migration is auditable, not a mystery.
 */

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

/** file => [slug, category, order, image, thumb] */
$map = [
    'noble_mono.html'   => ['noble',   'water-soluble-speciality', 10, 'images/big_noble_prod.png',    'images/noble_prod.png'],
    'emerald_pota.html' => ['emerald', 'water-soluble-speciality', 20, 'images/big_emerald_prod.png',  'images/emerald_prod.png'],
    'zest_mono.html'    => ['zest',    'water-soluble-speciality', 30, 'images/big_zest_prod.png',     'images/zest_prod.png'],
    'praise.html'       => ['praise',  'water-soluble-speciality', 40, 'images/praise_prod.png',       'images/praise_prod.png'],
    'lush_pota.html'    => ['lush',    'water-soluble-speciality', 50, 'images/big_lush_prod.png',     'images/lush_prod.png'],
    'rank_cal.html'     => ['rank',    'secondary-nutrients',      60, 'images/rank_prod.png',         'images/rank_prod.png'],
    'star_pota.html'    => ['star',    'secondary-nutrients',      70, 'images/big_2star_prod.png',    'images/big_2star_prod.png'],
    'magsul.html'       => ['magsul',  'secondary-nutrients',      80, 'images/big_smr_mag_prod.png',  'images/smr_mag_prod.png'],
    's_bor.html'        => ['boron',   'micro-nutrients',          90, 'images/big_smrboron_prod.png', 'images/smr_boron_prod.png'],
    's_zinc.html'       => ['zinc',    'micro-nutrients',         100, 'images/big_smrzinc_prod.png',  'images/smr_zinc_prod.png'],
];

function text(string $html): string
{
    $html = str_replace(["\r", "\n", "\t"], ' ', $html);
    $html = str_replace(['&nbsp;', '<br>', '<br/>', '<br />'], ' ', $html);
    $html = strip_tags($html);
    $html = trim(preg_replace('/\s+/u', ' ', $html) ?? '');

    // Line wrapping in the source splits numbers: "0. 5 % max" -> "0.5 % max"
    return preg_replace('/\s*\.\s*(?=\d)/', '.', $html) ?? $html;
}

$products = [];

foreach ($map as $file => [$slug, $category, $order, $image, $thumb]) {
    $path = WEB_ROOT . '/' . $file;
    if (!is_file($path)) {
        fwrite(STDERR, "MISSING: {$file}\n");
        continue;
    }

    $html = file_get_contents($path);

    preg_match('~(?s)<section class="sec-padding">(.*?)</section>~', $html, $m);
    $section = $m[1] ?? '';
    if ($section === '') {
        fwrite(STDERR, "NO SECTION: {$file}\n");
        continue;
    }

    // Heading: "EMERALD (POTASSIUM NITRATE N-P-K 13-00-45)"
    preg_match('~<h5 class="uppercase less-mar2">(.*?)</h5>~', $section, $m);
    $heading = text($m[1] ?? '');
    $name    = $heading;
    $subtitle = '';
    if (preg_match('~^(.+?)\s*\((.+)\)$~', $heading, $h)) {
        $name     = trim($h[1]);
        $subtitle = trim($h[2]);
    }

    // Composition: the two pricetable <ul class="features-list"> lists.
    // They live in a separate <section class="sec-padd"> after the copy block.
    preg_match_all('~(?s)<ul class="features-list">(.*?)</ul>~', $html, $lists);
    $parameters = preg_match_all('~<li[^>]*>(.*?)</li>~s', $lists[1][0] ?? '', $a) ? array_map('text', $a[1]) : [];
    $values     = preg_match_all('~<li[^>]*>(.*?)</li>~s', $lists[1][1] ?? '', $b) ? array_map('text', $b[1]) : [];

    $composition = [];
    foreach ($parameters as $i => $parameter) {
        if (isset($values[$i]) && $parameter !== '' && $values[$i] !== '') {
            $composition[] = ['parameter' => $parameter, 'value' => $values[$i]];
        }
    }

    // Bullets: first plain <ul> outside the pricetable blocks.
    $withoutTables = preg_replace('~(?s)<div class="pricetable-holder7">.*?</div>\s*</div>~', '', $section);
    $withoutTables = preg_replace('~(?s)<div class="pricetable-top-bg-strip"></div>~', '', (string) $withoutTables);

    preg_match('~(?s)<ul(?! class="features-list")[^>]*>(.*?)</ul>~', (string) $withoutTables, $ul);
    $bullets = preg_match_all('~<li[^>]*>(.*?)</li>~s', $ul[1] ?? '', $c) ? array_map('text', $c[1]) : [];
    $bullets = array_values(array_filter($bullets, static fn(string $s): bool => $s !== ''));

    // Crops arrive as the last bullet: "Crops: Fruit trees, Vegetables, ..."
    $crops = [];
    foreach ($bullets as $i => $bullet) {
        if (stripos($bullet, 'Crops:') === 0) {
            $list = trim(substr($bullet, 6));
            $list = rtrim($list, '.');
            $crops = array_map('trim', explode(',', $list));
            unset($bullets[$i]);
        }
    }
    $bullets = array_values($bullets);

    // Advantages heading + intro paragraphs.
    preg_match('~<b>(.*?)</b>~s', (string) $withoutTables, $b);
    $advantagesTitle = text($b[1] ?? '');

    $body = preg_replace('~(?s)<b>.*?</b>~', '', (string) $withoutTables) ?? '';
    $body = preg_replace('~(?s)<ul.*?</ul>~', '', $body) ?? '';
    $body = preg_replace('~(?s)<div class="col-md-6 text-left nopadding">.*?</div>~', '', $body) ?? '';

    preg_match_all('~(?s)<p[^>]*>(.*?)</p>~', $body, $ps);
    $paragraphs = array_values(array_filter(array_map('text', $ps[1] ?? []), static fn(string $s): bool => $s !== ''));

    $products[] = [
        'slug'             => $slug,
        'name'             => $name,
        'subtitle'         => $subtitle,
        'category'         => $category,
        'status'           => 'published',
        'featured'         => true,
        'order'            => $order,
        'image'            => $image,
        'image_alt'        => $name . ' ' . $subtitle . ' pack',
        'intro'            => $paragraphs,
        'advantages_title' => $advantagesTitle,
        'advantages'       => $bullets,
        'crops'            => $crops,
        'outro'            => [],
        'composition'      => $composition,
        'seo'              => ['title' => '', 'description' => ''],
        'created'          => date('Y-m-d'),
        'updated'          => date('Y-m-d'),
    ];
}

// --- Corrections confirmed with the site owner -------------------------------
// The live HTML contains these errors; they are fixed in the data, not in the
// legacy files, which are deleted later anyway.
foreach ($products as &$product) {
    if ($product['slug'] === 'zest' && isset($product['composition'][0])) {
        $product['composition'][0]['parameter'] = preg_replace('/^A(?=Water)/', '', $product['composition'][0]['parameter']);
    }
    if ($product['slug'] === 'praise') {
        $product['subtitle']         = 'N-P-K 19-11-11 + TE';
        $product['advantages_title'] = 'Advantages of Jagathi PRAISE NPK 19-11-11 + TE :';
        $product['image_alt']        = 'PRAISE NPK 19-11-11 + TE water soluble fertilizer pack';
    }
}
unset($product);

// Ultramax appears in the products grid but has never had a page. Kept as a
// draft so it can be completed in the admin panel instead of inventing copy.
$products[] = [
    'slug'             => 'ultramax',
    'name'             => 'ULTRAMAX',
    'subtitle'         => 'Micro Nutrient Mixture',
    'category'         => 'micro-nutrients',
    'status'           => 'draft',
    'featured'         => false,
    'order'            => 110,
    'image'            => 'images/big_ultramax_prod.png',
    'image_alt'        => 'ULTRAMAX micro nutrient mixture pack',
    'intro'            => [],
    'advantages_title' => '',
    'advantages'       => [],
    'crops'            => [],
    'outro'            => [],
    'composition'      => [],
    'seo'              => ['title' => '', 'description' => ''],
    'created'          => date('Y-m-d'),
    'updated'          => date('Y-m-d'),
];

Store::write('products', $products);
printf("Wrote %d products to app/data/products.json\n\n", count($products));
foreach ($products as $p) {
    printf(
        "  %-9s %-34s intro=%d adv=%d crops=%d comp=%d\n",
        $p['slug'],
        mb_substr($p['name'] . ' (' . $p['subtitle'] . ')', 0, 34),
        count($p['intro']),
        count($p['advantages']),
        count($p['crops']),
        count($p['composition'])
    );
}
