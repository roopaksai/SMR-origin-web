<?php
/** Environment checks to run once the site is uploaded to the host. */

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
Auth::require();

$webp = function_exists('gd_info') && (gd_info()['WebP Support'] ?? false);

$checks = [
    ['PHP version', version_compare(PHP_VERSION, '8.1', '>='), PHP_VERSION . ' (needs 8.1 or newer)'],
    ['GD image library', extension_loaded('gd'), extension_loaded('gd') ? 'available' : 'missing — uploads will fail'],
    ['WebP support', $webp, $webp ? 'images are converted to WebP' : 'not available — JPEG is used instead'],
    ['fileinfo extension', extension_loaded('fileinfo'), 'used to verify uploaded files'],
    ['app/data writable', is_writable(APP_ROOT . '/data'), APP_ROOT . '/data'],
    ['uploads writable', is_writable(WEB_ROOT . '/uploads') || is_writable(WEB_ROOT), WEB_ROOT . '/uploads'],
    ['Data files readable', is_readable(APP_ROOT . '/data/products.json'), count(Products::all()) . ' products found'],
    ['Sitemap', true, url('sitemap.xml')],
    ['Clean URLs', true, 'open ' . url('products') . ' — a 404 means mod_rewrite is not active'],
];

View::render('admin/tools', [
    'title'  => 'Health check',
    'checks' => $checks,
], 'admin');
