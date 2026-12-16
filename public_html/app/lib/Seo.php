<?php
/**
 * Every page's metadata in one place: title, description, keywords, canonical,
 * Open Graph and JSON-LD. Product pages are generated from catalog records,
 * so a new chemical name or category is indexable as soon as it is saved.
 */

declare(strict_types=1);

final class Seo
{
    private const SITE = 'SMR Agro Nutrients';

    private const PAGES = [
        'home'     => ['SMR Agro Nutrients | Water Soluble Fertilizers, Telangana',
                       'SMR Agro Nutrients Private Limited, Waddepalli, Telangana. 100% water soluble fertilizers, secondary nutrients and micro nutrients for Indian farmers under the JAGATHI brand.'],
        'products' => ['Fertilizers | 100% Water Soluble, Secondary & Micro Nutrients',
                       'The full SMR Agro Nutrients range: insecticides, fungicides, herbicides, plant growth regulators, biostimulants and fertilizers with composition, label and leaflet details.'],
        'about'    => ['About SMR Agro Nutrients | JAGATHI brand since 2013',
                       'Established in 2013 in Jogulamba Gadwal, Telangana, SMR Agro Nutrients supplies water soluble plant nutrients to farmers under the brand name JAGATHI.'],
        'contact'  => ['Contact SMR Agro Nutrients | Waddepalli, Telangana',
                       'Contact SMR Agro Nutrients Private Limited for product enquiries, dealership and technical support. Telephone and WhatsApp +91 9963044577.'],
        'gallery'  => ['Gallery | SMR Agro Nutrients factory and events',
                       'Photographs of the SMR Agro Nutrients factory at Waddepalli and of events with farmers and dealers.'],
        '404'      => ['Page not found', ''],
    ];

    /**
     * Questions and answers shared by the visible FAQ block and the FAQPage
     * structured data. Keeping one source avoids the two drifting apart.
     */
    public static function productFaqs(array $product): array
    {
        $name     = trim((string) ($product['name'] ?? 'Product'));
        $chemical = trim((string) ($product['chemical_name'] ?? $product['subtitle'] ?? ''));
        $category = Categories::name((string) ($product['category'] ?? ''));
        $company  = Settings::get('company_name');

        $about = $name . ' is a product in the '
            . ($category !== '' ? $category : 'crop protection and plant nutrition')
            . ' range from ' . $company . ', sold under the JAGATHI brand.';
        if ($chemical !== '') {
            $about .= ' Its chemical composition is ' . $chemical . '.';
        } else {
            $about .= ' Chemical composition details are available on request.';
        }

        return [
            [
                'What is ' . $name . '?',
                $about,
            ],
            [
                'What is the chemical composition of ' . $name . '?',
                $chemical !== ''
                    ? 'The chemical composition of ' . $name . ' is ' . $chemical . '.'
                    : 'The exact composition of ' . $name . ' is not published here. Contact ' . $company . ' for technical details.',
            ],
            [
                'Where can I get technical details or enquire about ' . $name . '?',
                'Contact ' . $company . ' in Waddepalli, Jogulamba Gadwal, Telangana, India. Phone ' . Settings::get('phone') . ', email ' . Settings::get('email') . '.',
            ],
        ];
    }

    /** Category-level questions, also used by the visible FAQ block. */
    public static function categoryFaqs(string $categorySlug): array
    {
        $category = Categories::find($categorySlug) ?? [];
        $name     = (string) ($category['name'] ?? 'Products');
        $products = Products::published($categorySlug);
        $company  = Settings::get('company_name');

        $samples = [];
        foreach (array_slice($products, 0, 12) as $product) {
            $pName = trim((string) ($product['name'] ?? ''));
            $pChem = trim((string) ($product['chemical_name'] ?? ''));
            $samples[] = $pName . ($pChem !== '' ? ' (' . $pChem . ')' : '');
        }

        return [
            [
                'Which ' . $name . ' products does ' . $company . ' make?',
                'The ' . $name . ' range includes ' . ($samples !== [] ? implode(', ', $samples) . '.' : 'a number of products; contact us for the current list.'),
            ],
            [
                'Who manufactures ' . $name . ' products?',
                $company . ' manufactures and supplies ' . $name . ' products under the JAGATHI brand from Waddepalli, Jogulamba Gadwal, Telangana, India.',
            ],
        ];
    }

    /** Product page: chemical name + category are in the title and structured data. */
    public static function forProduct(array $product): array
    {
        $name     = (string) ($product['name'] ?? '');
        $chemical = trim((string) ($product['chemical_name'] ?? $product['subtitle'] ?? ''));
        $category = Categories::name((string) ($product['category'] ?? ''));
        $heading  = $chemical !== '' ? $name . ' (' . $chemical . ')' : $name;

        $title = trim((string) ($product['seo']['title'] ?? ''));
        if ($title === '') {
            $title = $name . ($chemical !== '' ? ' - ' . $chemical : '');
            if ($category !== '') {
                $title .= ' | ' . $category;
            }
            $title .= ' | ' . self::SITE;
        }

        $description = trim((string) ($product['seo']['description'] ?? ''));
        if ($description === '') {
            $first = trim((string) ($product['description'] ?? ''));
            if ($first === '' && !empty($product['intro'])) {
                $first = (string) ($product['intro'][0] ?? '');
            }
            if ($first !== '') {
                $description = self::shorten($first, 158);
            } else {
                $description = $chemical !== ''
                    ? $chemical . ' - ' . $name . ' by SMR Agro Nutrients (JAGATHI).'
                      . ($category !== '' ? ' ' . $category . ' product with label and leaflet details.' : '')
                    : $name . ' by SMR Agro Nutrients (JAGATHI), available across Telangana and Andhra Pradesh.';
            }
        }

        $keywords = self::joinUnique([
            $name,
            $chemical,
            $category,
            $category !== '' ? strtolower($category) : '',
            $chemical !== '' ? $chemical . ' manufacturer' : '',
            $chemical !== '' ? $chemical . ' supplier' : '',
            self::SITE,
            'JAGATHI',
        ]);

        $canonical = self::absolute(url('products/' . ($product['slug'] ?? '')));

        $schemas = [
            self::productSchema($product, $canonical),
            self::breadcrumbSchema([
                ['Home', self::absolute(url('/'))],
                ['Products', self::absolute(url('products'))],
                [$category, self::absolute(url('products?category=' . ($product['category'] ?? '')))],
                [$name, $canonical],
            ]),
            self::faqSchema(self::productFaqs($product)),
        ];

        return self::build($title, $description, $canonical, $product, 'product', $schemas, $keywords);
    }

    /** Category listing: /products?category=insecticides etc. */
    public static function forCategory(string $categorySlug): array
    {
        $category = Categories::find($categorySlug) ?? [];
        $name     = (string) ($category['name'] ?? 'Products');
        $products = Products::published($categorySlug);

        $title = $name . ' | SMR Agro Nutrients';

        $samples = [];
        foreach (array_slice($products, 0, 12) as $product) {
            $pName = trim((string) ($product['name'] ?? ''));
            $pChem = trim((string) ($product['chemical_name'] ?? ''));
            $samples[] = $pName . ($pChem !== '' ? ' (' . $pChem . ')' : '');
        }

        $description = $name . ' by SMR Agro Nutrients (JAGATHI): '
            . ($samples !== [] ? implode(', ', $samples) . '.' : 'Explore our full range.');

        $keywords = self::joinUnique(array_merge([
            $name,
            strtolower($name),
            $name . ' products',
            $name . ' manufacturers India',
            $name . ' supplier Telangana',
            self::SITE,
            'JAGATHI',
        ], array_map(
            static fn(array $p): string => trim((string) ($p['chemical_name'] ?? '')),
            array_slice($products, 0, 12)
        )));

        $canonical = self::absolute(url('products?category=' . $categorySlug));

        $schemas = [
            self::itemListSchema($name . ' by SMR Agro Nutrients', $products),
            self::breadcrumbSchema([
                ['Home', self::absolute(url('/'))],
                ['Products', self::absolute(url('products'))],
                [$name, $canonical],
            ]),
            self::faqSchema(self::categoryFaqs($categorySlug)),
            self::organisationSchema(),
        ];

        return self::build(
            $title,
            self::shorten($description, 160),
            $canonical,
            null,
            'website',
            $schemas,
            $keywords
        );
    }

    public static function forPage(string $key, ?string $title = null): array
    {
        [$defaultTitle, $description] = self::PAGES[$key] ?? [self::SITE, ''];

        $canonical = self::absolute(url($key === 'home' ? '' : $key));

        $schemas   = [self::organisationSchema()];
        $keywords  = self::joinUnique([
            self::SITE,
            'JAGATHI',
            'fertilizers',
            'insecticides',
            'fungicides',
            'herbicides',
            'plant growth regulators',
            'biostimulants',
            'water soluble fertilizers Telangana',
        ]);

        if ($key === 'home') {
            $schemas[] = self::websiteSchema();
            $schemas[] = self::itemListSchema('Featured products', Products::featured());
        } elseif ($key === 'products') {
            $schemas[] = self::itemListSchema('All products', Products::published());
        }

        return self::build(
            $title ?? $defaultTitle,
            $description,
            $canonical,
            null,
            'website',
            $schemas,
            $keywords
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

        return $trimmed . '...';
    }

    /** Comma list without duplicates or empty values. */
    private static function joinUnique(array $values): string
    {
        $clean = [];
        foreach ($values as $value) {
            $value = trim((string) $value);
            if ($value === '' || in_array($value, $clean, true)) {
                continue;
            }
            $clean[] = $value;
        }

        return implode(', ', $clean);
    }

    private static function build(
        string $title,
        string $description,
        string $canonical,
        ?array $product,
        string $type,
        array $schemas,
        string $keywords = ''
    ): array {
        $image = $product !== null && !empty($product['image'])
            ? self::absolute(url($product['image']))
            : self::absolute(url('images/logo01.jpg'));

        return [
            'title'       => $title,
            'description' => $description,
            'keywords'    => $keywords,
            'canonical'   => $canonical,
            'image'       => $image,
            'type'        => $type,
            'jsonld'      => $schemas,
        ];
    }

    /** FAQPage markup must mirror the questions visible on the page. */
    private static function faqSchema(array $faqs): array
    {
        $entities = [];
        foreach ($faqs as [$question, $answer]) {
            $entities[] = [
                '@type'            => 'Question',
                'name'             => $question,
                'acceptedAnswer'   => ['@type' => 'Answer', 'text' => $answer],
            ];
        }

        return [
            '@context'  => 'https://schema.org',
            '@type'     => 'FAQPage',
            'mainEntity' => $entities,
        ];
    }

    private static function websiteSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type'    => 'WebSite',
            'name'     => self::SITE,
            'url'      => self::absolute(url('')),
            'publisher' => ['@type' => 'Organization', 'name' => Settings::get('company_name')],
            'potentialAction' => [
                '@type'       => 'SearchAction',
                'target'      => self::absolute(url('products')) . '?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    /** ItemList helps search engines see every product/chemical in a category. */
    private static function itemListSchema(string $listName, array $products): array
    {
        $items = [];
        foreach (array_values($products) as $i => $product) {
            $pName = trim((string) ($product['name'] ?? ''));
            $pChem = trim((string) ($product['chemical_name'] ?? $product['subtitle'] ?? ''));
            $items[] = [
                '@type'    => 'ListItem',
                'position' => $i + 1,
                'name'     => $pChem !== '' ? $pName . ' - ' . $pChem : $pName,
                'url'      => self::absolute(url('products/' . ($product['slug'] ?? ''))),
            ];
        }

        return [
            '@context'      => 'https://schema.org',
            '@type'         => 'ItemList',
            'name'          => $listName,
            'numberOfItems' => count($items),
            'itemListElement' => $items,
        ];
    }

    private static function organisationSchema(): array
    {
        $schema = [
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

        // Only real, configured links are emitted. Empty settings are skipped.
        $social = array_values(array_filter([
            Settings::get('facebook'),
            Settings::get('twitter'),
            Settings::get('youtube'),
            Settings::get('linkedin'),
        ]));
        if ($social !== []) {
            $schema['sameAs'] = $social;
        }

        return $schema;
    }

    private static function productSchema(array $product, string $canonical): array
    {
        $name     = (string) ($product['name'] ?? '');
        $chemical = trim((string) ($product['chemical_name'] ?? $product['subtitle'] ?? ''));
        if ($chemical !== '') {
            $name .= ' - ' . $chemical;
        }

        $descSource = trim((string) ($product['description'] ?? ''));
        if ($descSource === '' && !empty($product['intro'])) {
            $descSource = (string) ($product['intro'][0] ?? '');
        }
        if ($descSource === '') {
            $descSource = $name . ' from SMR Agro Nutrients, available across Telangana and Andhra Pradesh.';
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
        // inventing one would be false markup. Chemical composition is real data.
        $properties = [];
        if ($chemical !== '') {
            $properties[] = [
                '@type' => 'PropertyValue',
                'name'  => 'Chemical composition',
                'value' => $chemical,
            ];
        }
        foreach ($product['composition'] ?? [] as $row) {
            if (is_array($row) && ($row['parameter'] ?? '') !== '' && ($row['value'] ?? '') !== '') {
                $properties[] = [
                    '@type' => 'PropertyValue',
                    'name'  => $row['parameter'],
                    'value' => $row['value'],
                ];
            }
        }
        if ($properties !== []) {
            $schema['additionalProperty'] = $properties;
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
