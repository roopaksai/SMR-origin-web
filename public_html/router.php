<?php
/**
 * Router for PHP's built-in server (local development only).
 *
 *     .tools\php\php.exe -S localhost:8000 -t public_html public_html\router.php
 *
 * It mirrors public_html/.htaccess so the URLs behave the same locally as on
 * Apache. It is never used in production.
 */

declare(strict_types=1);

$path = urldecode((string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'));
$root = __DIR__;

// Folders that must never be served (Apache denies these via .htaccess).
if (preg_match('#^/(app|data|_trash)(/|$)#', $path)) {
    http_response_code(403);
    echo 'Forbidden';
    return true;
}

// Real files (css, js, images) are served as-is.
if ($path !== '/' && is_file($root . $path)) {
    return false;
}

/** Legacy URL => new path. Mirrors the Redirect lines in .htaccess. */
$legacy = [
    '/index.html'        => '/',
    '/products.html'     => '/products',
    '/about.html'        => '/about',
    '/contact.html'      => '/contact',
    '/image_gal.html'    => '/gallery',
    '/event_gal.html'    => '/gallery/events',
    '/video_gal.html'    => '/gallery/events',
    '/noble_mono.html'   => '/products/noble',
    '/honor_mono.html'   => '/products/noble',
    '/emerald_pota.html' => '/products/emerald',
    '/zest_mono.html'    => '/products/zest',
    '/rank_cal.html'     => '/products/rank',
    '/lush_pota.html'    => '/products/lush',
    '/star_pota.html'    => '/products/star',
    '/praise.html'       => '/products/praise',
    '/magsul.html'       => '/products/magsul',
    '/s_bor.html'        => '/products/boron',
    '/s_zinc.html'       => '/products/zinc',
];

if (isset($legacy[$path])) {
    header('Location: ' . $legacy[$path], true, 301);
    return true;
}

$gone = ['/index9.html', '/products2.html', '/products3.html', '/water_sol_comp.html',
         '/water_sol_fer.html', '/water_sol_spec.html', '/products15-01-2026.html',
         '/index_26-01-2026.html'];

if (in_array($path, $gone, true)) {
    http_response_code(410);
    echo 'This page has been removed.';
    return true;
}

// /products/{slug}
if (preg_match('#^/products/([a-z0-9\-]+)/?$#', $path, $m)) {
    $_GET['slug'] = $m[1];
    require $root . '/product.php';
    return true;
}

$routes = [
    '/products'       => 'products.php',
    '/gallery/events' => 'gallery.php',
    '/gallery'        => 'gallery.php',
    '/about'          => 'about.php',
    '/contact'        => 'contact.php',
    '/sitemap.xml'    => 'sitemap.php',
    '/admin'          => 'admin/index.php',
    '/'               => 'index.php',
];

$trimmed = rtrim($path, '/') ?: '/';

if (isset($routes[$trimmed])) {
    if ($trimmed === '/gallery/events') {
        $_GET['view'] = 'events';
    }
    require $root . '/' . $routes[$trimmed];
    return true;
}

// Directory URLs such as /admin/ resolve to their index file.
if (str_ends_with($path, '/') && is_file($root . $path . 'index.php')) {
    require $root . $path . 'index.php';
    return true;
}

require $root . '/404.php';
return true;
