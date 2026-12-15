<?php
/**
 * The only place that touches the filesystem for content.
 *
 * Every read and write of a JSON data file goes through here, which means
 * atomic writes and corruption handling exist once instead of in each caller.
 */

declare(strict_types=1);

final class Store
{
    private static string $dir = '';

    public static function init(string $dir): void
    {
        self::$dir = rtrim(str_replace('\\', '/', $dir), '/');

        if (!is_dir(self::$dir)) {
            @mkdir(self::$dir, 0755, true);
        }
    }

    public static function path(string $name): string
    {
        return self::$dir . '/' . $name . '.json';
    }

    /** Read a whole collection. Missing or corrupt file => $default. */
    public static function read(string $name, array $default = []): array
    {
        $file = self::path($name);

        if (!is_file($file)) {
            return $default;
        }

        $raw = file_get_contents($file);

        // A byte-order mark from an editor such as Notepad breaks json_decode
        // and would otherwise take the whole site down.
        if (is_string($raw) && str_starts_with($raw, "\xEF\xBB\xBF")) {
            $raw = substr($raw, 3);
        }

        $data = $raw === false ? null : json_decode($raw, true);

        return is_array($data) ? $data : $default;
    }

    /**
     * Replace a collection. Writes a temp file first, then renames, so a
     * crash mid-write can never leave a half-written JSON file behind.
     */
    public static function write(string $name, array $data): void
    {
        $file = self::path($name);
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        if ($json === false) {
            throw new RuntimeException('Cannot encode "' . $name . '": ' . json_last_error_msg());
        }

        $tmp = $file . '.' . bin2hex(random_bytes(4)) . '.tmp';

        if (file_put_contents($tmp, $json . "\n", LOCK_EX) === false) {
            throw new RuntimeException('Cannot write "' . $name . '". Check permissions on app/data.');
        }

        if (!rename($tmp, $file)) {
            @unlink($tmp);
            throw new RuntimeException('Cannot replace "' . $name . '".');
        }

        @chmod($file, 0644);
    }
}
