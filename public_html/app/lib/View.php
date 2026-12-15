<?php
/**
 * Template rendering. A page view is captured, then wrapped in the layout,
 * so header and footer exist exactly once for the whole site.
 */

declare(strict_types=1);

final class View
{
    /** Render app/views/pages/{$page}.php inside app/views/layouts/{$layout}.php. */
    public static function render(string $page, array $data = [], string $layout = 'main'): void
    {
        $data['content'] = self::capture('pages/' . $page, $data);
        echo self::capture('layouts/' . $layout, $data);
    }

    /** Echo a fragment from app/views/partials/. */
    public static function partial(string $name, array $data = []): void
    {
        echo self::capture('partials/' . $name, $data);
    }

    /** Render a page with no layout (login screen). */
    public static function plain(string $page, array $data = []): void
    {
        echo self::capture('pages/' . $page, $data);
    }

    /** Raw HTML stored as a content file, with %BASE% expanded. */
    public static function content(string $name): string
    {
        $file = APP_ROOT . '/views/content/' . $name . '.php';

        if (!is_file($file)) {
            return '';
        }

        ob_start();
        include $file;

        return str_replace('%BASE%', base_path(), (string) ob_get_clean());
    }

    private static function capture(string $template, array $data): string
    {
        $file = APP_ROOT . '/views/' . $template . '.php';

        if (!is_file($file)) {
            throw new RuntimeException('Missing view: ' . $template);
        }

        extract($data, EXTR_SKIP);
        ob_start();
        include $file;

        return (string) ob_get_clean();
    }
}
