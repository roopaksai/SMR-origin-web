<?php
/**
 * Global helper functions. Kept tiny on purpose.
 */

declare(strict_types=1);

/**
 * URL path prefix the app is served from: '' at a domain root,
 * '/smr' when the project sits in a subfolder of htdocs.
 */
function base_path(): string
{
    static $base = null;

    if ($base === null) {
        $docroot = rtrim(str_replace('\\', '/', (string) ($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
        $web     = str_replace('\\', '/', WEB_ROOT);

        if ($docroot !== '' && str_starts_with($web, $docroot)) {
            $base = rtrim(substr($web, strlen($docroot)), '/');
        } else {
            $base = '';   // CLI: PHP's built-in server, scripts, cron
        }
    }

    return $base;
}

/** HTML-escape for output. Every dynamic value in a view goes through this. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** 'Mono Ammonium Phosphate' => 'mono-ammonium-phosphate'. */
function str_slug(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    return trim($text, '-');
}

/** Site-absolute path, e.g. url('products') => '/products'. */
function url(string $path = ''): string
{
    return base_path() . '/' . ltrim($path, '/');
}

/** Public asset path, e.g. asset('css/default.css'). */
function asset(string $path): string
{
    return url($path);
}

/** Reply with a real 404 page and stop. */
function abort_404(): never
{
    http_response_code(404);
    View::render('404', ['seo' => Seo::forPage('404', 'Page not found')]);
    exit;
}

/** 301 to a site-absolute path. */
function redirect(string $path, int $code = 301): never
{
    header('Location: ' . url($path), true, $code);
    exit;
}
