<?php
/**
 * Every page's metadata in one place: title, description, canonical,
 * Open Graph and JSON-LD. Pages used to have none of this.
 */

declare(strict_types=1);

final class Seo
{
    private const SITE = 'SMR Agro Nutrients';

    private const PAGES = [
        'home'     => ['SMR Agro Nutrients | Water Soluble Fertilizers, Telangana',
                       'SMR Agro Nutrients Private Limited, Waddepalli, Telangana. 100% water soluble fertilizers, secondary nutrients and micro nutrients for Indian farmers under the JAGATHI brand.'],
        'products' => ['Fertilizers | 100% Water Soluble, Secondary & Micro Nutrients',
                       'The full SMR Agro Nutrients range: water soluble fertilizers, secondary nutrient fertilizers and micro nutrients with composition and application guidance.'],
        'about'    => ['About SMR Agro Nutrients | JAGATHI brand since 2013',
                       'Established in 2013 in Jogulamba Gadwal, Telangana, SMR Agro Nutrients supplies water soluble plant nutrients to farmers under the brand name JAGATHI.'],
        'contact'  => ['Contact SMR Agro Nutrients | Waddepalli, Telangana',
                       'Contact SMR Agro Nutrients Private Limited for product enquiries, dealership and technical support. Telephone and WhatsApp +91 9963044577.'],
        'gallery'  => ['Gallery | SMR Agro Nutrients factory and events',
                       'Photographs of the SMR Agro Nutrients factory at Waddepalli and of events with farmers and dealers.'],
        '404'      => ['Page not found', ''],
    ];

    public static function forProduct(array $product): array
    {
        $name     = (string) ($product['name'] ?? '');
        $subtitle = trim((string) ($product['chemical_name'] ?? $product['subtitle'] ?? ''));
        $heading  = $subtitle !== '' ? $name . ' (' . $subtitle . ')' : $name;

        $title = trim((string) ($product['seo']['title'] ?? ''));
        if ($title === '') {
            $title = $heading . ' | ' . self::SITE;
        }

        $description = trim((string) ($product['seo']['description'] ?? ''));
        if ($description === '') {
            $first       = trim((string) ($product['description'] ?? ''));
            if ($first === '' && !empty($product['intro'])) {
                $first = (string) ($product['intro'][0] ?? '');
            }
            $description = $first !== ''
                ? self::shorten($first, 158)
                : $heading . ' from SMR Agro Nutrients, available across Telangana and Andhra Pradesh.';
        }

        $canonical = self::absolute(url('products/' . ($product['slug'] ?? '')));

        $schemas = [
            self::productSchema($product, $canonical),
            self::breadcrumbSchema([
                ['Home', self::absolute(url('/'))],
                ['Products', self::absolute(url('products'))],
                [Categories::name((string) ($product['category'] ?? '')), self::absolute(url('products?category=' . ($product['category'] ?? '')))],
                [$name, $canonical],
            ]),
        ];

        return self::build($title, $description, $canonical, $product, 'product', $schemas);
    }

    public static function forPage(string $key, ?string $title = null): array
    {
        [$defaultTitle, $description] = self::PAGES[$key] ?? [self::SITE, ''];

        $canonical = self::absolute(url($key === 'home' ? '' : $key));

        return self::build(
            $title ?? $defaultTitle,
            $description,
            $canonical,
            null,
            'website',
            [self::organisationSchema()]
        );
    }

    private static function absolute(string $path): string
    {
        return 'https://' . CANONICAL_HOST . $path;
    }

    /** Trim to a whole word near $limit characters. */
    private static function shorten(string $text, int $limit): string
    {
        $text = trim(preg_replace('/\s+/', ' ', strip_tags($text)) ?? '');

        $len = function_exists('mb_strlen') ? mb_strlen($text) : strlen($text);
        if ($len <= $limit) {
            return $text;
        }

        $cut = function_exists('mb_substr') ? mb_substr($text, 0, $limit) : substr($text, 0, $limit);
        $pos = function_exists('mb_strrpos') ? mb_strrpos($cut, ' ') : strrpos($cut, ' ');

        $trimmed = $pos !== false
            ? (function_exists('mb_substr') ? mb_substr($cut, 0, $pos) : substr($cut, 0, $pos))
            : $cut;

        return $trimmed . '…';
    }

    private static function build(
        string $title,
        string $description,
        string $canonical,
        ?array $product,
        string $type,
        array $schemas
    ): array {
        $image = $product !== null && !empty($product['image'])
            ? self::absolute(url($product['image']))
            : self::absolute(url('images/logo01.jpg'));

        return [
            'title'       => $title,
            'description' => $description,
            'canonical'   => $canonical,
            'image'       => $image,
            'type'        => $type,
            'jsonld'      => $schemas,
        ];
    }

    private static function organisationSchema(): array
    {
        return [
            '@context'  => 'https://schema.org',
            '@type'     => 'Organization',
            'name'      => Settings::get('company_name'),
            'url'       => self::absolute(url('')),
            'logo'      => self::absolute(url('images/logo01.jpg')),
            'email'     => Settings::get('email'),
            'telephone' => Settings::get('phone'),
            'address'   => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => Settings::get('address_line1') . ', ' . Settings::get('address_line2'),
                'addressLocality' => 'Waddepalli',
                'addressRegion'   => 'Telangana',
                'postalCode'      => '509126',
                'addressCountry'  => 'IN',
            ],
        ];
    }

    private static function productSchema(array $product, string $canonical): array
    {
        $name = (string) ($product['name'] ?? '');
        $subtitle = trim((string) ($product['chemical_name'] ?? $product['subtitle'] ?? ''));
        if ($subtitle !== '') {
            $name .= ' ' . $subtitle;
        }

        $descSource = trim((string) ($product['description'] ?? ''));
        if ($descSource === '' && !empty($product['intro'])) {
            $descSource = (string) ($product['intro'][0] ?? '');
        }
        if ($descSource === '') {
            $descSource = $name;
        }

        $schema = [
            '@context'     => 'https://schema.org',
            '@type'        => 'Product',
            'name'         => $name,
            'description'  => self::shorten($descSource, 300),
            'url'          => $canonical,
            'category'     => Categories::name((string) ($product['category'] ?? '')),
            'brand'        => ['@type' => 'Brand', 'name' => 'JAGATHI'],
            'manufacturer' => ['@type' => 'Organization', 'name' => Settings::get('company_name')],
        ];

        if (!empty($product['image'])) {
            $schema['image'] = self::absolute(url($product['image']));
        }

        // No prices are published anywhere on the site, so no offers block:
        // inventing one would be false markup. Composition is real data.
        if (!empty($product['composition'])) {
            $schema['additionalProperty'] = array_map(
                static fn(array $row): array => [
                    '@type' => 'PropertyValue',
                    'name'  => $row['parameter'],
                    'value' => $row['value'],
                ],
                $product['composition']
            );
        }

        return $schema;
    }

    private static function breadcrumbSchema(array $trail): array
    {
        $items = [];
        foreach ($trail as $i => [$name, $link]) {
            $items[] = [
                '@type'    => 'ListItem',
                'position' => $i + 1,
                'name'     => $name,
                'item'     => $link,
            ];
        }

        return [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => $items,
        ];
    }
}
