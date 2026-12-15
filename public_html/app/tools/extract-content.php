<?php
/**
 * One-off: copy the content area between the old header and footer into
 * app/views/content/*.php, rewriting links to the new clean URLs.
 *
 *     .tools\php\php.exe public_html\app\tools\extract-content.php
 */

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

$pages = [
    'about'   => 'about.html',
    'contact' => 'contact.html',
    'gallery' => 'image_gal.html',
    'events'  => 'event_gal.html',
];

/** Old file -> new path. Order matters: longest first. */
$links = [
    'index.html'         => '',
    'about.html'         => 'about',
    'contact.html'       => 'contact',
    'products.html'      => 'products',
    'image_gal.html'     => 'gallery',
    'event_gal.html'     => 'gallery/events',
    'video_gal.html'     => 'gallery/events',
    'noble_mono.html'    => 'products/noble',
    'emerald_pota.html'  => 'products/emerald',
    'zest_mono.html'     => 'products/zest',
    'rank_cal.html'      => 'products/rank',
    'lush_pota.html'     => 'products/lush',
    'star_pota.html'     => 'products/star',
    'praise.html'        => 'products/praise',
    'magsul.html'        => 'products/magsul',
    's_bor.html'         => 'products/boron',
    's_zinc.html'        => 'products/zinc',
];

$dir = APP_ROOT . '/views/content';
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

foreach ($pages as $name => $file) {
    $path = WEB_ROOT . '/' . $file;
    $html = file_get_contents($path);

    $start = strpos($html, '<!--end menu-->');
    $end   = strpos($html, '<section class="section-dark sec-padding">');

    if ($start === false || $end === false) {
        fwrite(STDERR, "SKIP {$file}: markers not found\n");
        continue;
    }

    $body = substr($html, $start + strlen('<!--end menu-->'), $end - $start - strlen('<!--end menu-->'));

    // Rewrite internal links to clean URLs.
    foreach ($links as $old => $new) {
        $body = str_replace('href="' . $old . '"', 'href="%BASE%/' . ltrim($new, '/') . '"', $body);
    }

    // Assets are relative to the page; make them root-relative so nested
    // URLs such as /gallery/events still resolve.
    $body = preg_replace('~(href|src)="(?!https?:|%BASE%|mailto:|tel:|#|/)~', '$1="%BASE%/', $body);

    // Drop the old broken form markup; contact.php renders its own.
    $body = preg_replace('~(?s)<form\b.*?</form>~', '{{FORM}}', $body);

    file_put_contents($dir . '/' . $name . '.php', trim($body) . "\n");
    printf("%-8s <- %-18s %6d bytes\n", $name, $file, strlen($body));
}
