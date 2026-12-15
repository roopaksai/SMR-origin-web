<?php
/**
 * Site-wide details that used to be hardcoded in 28 HTML files.
 * Phone, email, address and social links are edited once in /admin/settings.
 */

declare(strict_types=1);

final class Settings
{
    private static ?array $all = null;

    private const DEFAULTS = [
        'company_name'   => 'SMR AGRO NUTRIENTS PVT LIMITED',
        'tagline'        => 'Providing Best quality nutrients and services to farmers and Nutrition Management',
        'phone'          => '+91 9963044577',
        'whatsapp'       => '+91 9963044577',
        'email'          => 'smragro2021@gmail.com',
        'address_line1'  => 'D.No.10-74/24, Main Road',
        'address_line2'  => 'Shanthi Nagar, Waddepalli(M)',
        'address_line3'  => 'Jogulamba Gadwal Dist., Telangana - 509126',
        'map_query'      => 'Waddepalli, Jogulamba Gadwal, Telangana 509126',
        'facebook'       => '',
        'twitter'        => '',
        'youtube'        => '',
        'linkedin'       => '',
        'brochure'       => '',
    ];

    public static function all(): array
    {
        if (self::$all === null) {
            self::$all = array_merge(self::DEFAULTS, Store::read('settings'));
        }

        return self::$all;
    }

    public static function get(string $key, string $default = ''): string
    {
        $value = self::all()[$key] ?? $default;

        return is_scalar($value) ? (string) $value : $default;
    }

    /** Only keys that already exist are written — no arbitrary input lands in the file. */
    public static function save(array $values): void
    {
        $clean = [];

        foreach (array_keys(self::DEFAULTS) as $key) {
            if (array_key_exists($key, $values)) {
                $clean[$key] = trim((string) $values[$key]);
            }
        }

        Store::write('settings', array_merge(Store::read('settings'), $clean));
        self::$all = null;
    }

    public static function address(): string
    {
        return implode(', ', array_filter([
            self::get('address_line1'),
            self::get('address_line2'),
            self::get('address_line3'),
        ]));
    }

    /** Digits only, for tel: and wa.me links. */
    public static function phoneDigits(string $key = 'phone'): string
    {
        return preg_replace('/\D+/', '', self::get($key)) ?? '';
    }
}
