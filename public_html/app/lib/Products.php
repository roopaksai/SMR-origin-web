<?php
/**
 * Product collection.
 *
 * Callers never see the JSON file, never sort, never filter drafts and never
 * generate slugs. They ask Products a question and get an answer.
 */

declare(strict_types=1);

final class Products
{
    private static ?array $all = null;

    /** Everything, published or not, in display order. */
    public static function all(): array
    {
        if (self::$all === null) {
            $rows = Store::read('products');
            usort($rows, static fn(array $a, array $b): int => [
                $a['order'] ?? 999, $a['name'] ?? '',
            ] <=> [
                $b['order'] ?? 999, $b['name'] ?? '',
            ]);
            self::$all = $rows;
        }

        return self::$all;
    }

    /** Public-facing list, optionally limited to one category. */
    public static function published(?string $category = null): array
    {
        return array_values(array_filter(
            self::all(),
            static fn(array $p): bool => ($p['status'] ?? 'draft') === 'published'
                && ($category === null || ($p['category'] ?? '') === $category)
        ));
    }

    public static function featured(): array
    {
        return array_values(array_filter(
            self::published(),
            static fn(array $p): bool => !empty($p['featured'])
        ));
    }

    public static function find(string $slug): ?array
    {
        foreach (self::all() as $product) {
            if (($product['slug'] ?? '') === $slug) {
                return $product;
            }
        }

        return null;
    }

    public static function findPublished(string $slug): ?array
    {
        $product = self::find($slug);

        return $product !== null && ($product['status'] ?? '') === 'published' ? $product : null;
    }

    /** Other published products, same category first. */
    public static function related(array $product, int $limit = 3): array
    {
        $others = array_filter(
            self::published(),
            static fn(array $p): bool => ($p['slug'] ?? '') !== ($product['slug'] ?? '')
        );

        usort($others, static fn(array $a, array $b): int =>
            (int) (($b['category'] ?? '') === ($product['category'] ?? ''))
            <=> (int) (($a['category'] ?? '') === ($product['category'] ?? ''))
        );

        return array_slice($others, 0, $limit);
    }

    /** How many products a category holds, published or not. */
    public static function countIn(string $category): int
    {
        return count(array_filter(
            self::all(),
            static fn(array $p): bool => ($p['category'] ?? '') === $category
        ));
    }

    /**
     * Validate and persist one product. Returns a list of error messages;
     * an empty list means it was written.
     */
    public static function save(array $input): array
    {
        $errors = [];

        $name = trim((string) ($input['name'] ?? ''));
        if ($name === '') {
            $errors['name'] = 'Product name is required.';
        }

        $slug = str_slug((string) ($input['slug'] ?? ''));
        if ($slug === '') {
            $slug = str_slug($name);
        }
        if ($slug === '') {
            $errors['slug'] = 'Cannot build a URL from that name. Enter a slug.';
        }

        foreach (self::all() as $existing) {
            $isSelf = ($input['original_slug'] ?? null) === ($existing['slug'] ?? null);
            if (!$isSelf && ($existing['slug'] ?? '') === $slug) {
                $errors['slug'] = 'The URL "' . $slug . '" is already used by another product.';
                break;
            }
        }

        $category = (string) ($input['category'] ?? '');
        if ($category === '' || Categories::find($category) === null) {
            $errors['category'] = 'Choose a category.';
        }

        if ($errors !== []) {
            return $errors;
        }

        $rows       = self::all();
        $now        = date('Y-m-d');
        $created    = $input['created'] ?? null;
        $index      = null;
        $compositionInput = $input['composition'] ?? null;

        foreach ($rows as $i => $existing) {
            if (($existing['slug'] ?? '') === ($input['original_slug'] ?? $slug)) {
                $index   = $i;
                $created ??= $existing['created'] ?? $now;
                // The simplified form has no composition editor. Keep whatever
                // the record already has unless composition was explicitly sent.
                if ($compositionInput === null) {
                    $compositionInput = $existing['composition'] ?? [];
                }
                break;
            }
        }

        $product = [
            'slug'          => $slug,
            'name'          => $name,
            'chemical_name' => trim((string) ($input['chemical_name'] ?? $input['subtitle'] ?? '')),
            'category'      => $category,
            'status'        => ($input['status'] ?? 'draft') === 'published' ? 'published' : 'draft',
            'featured'      => !empty($input['featured']),
            'order'         => (int) ($input['order'] ?? 100),
            'image'         => trim((string) ($input['image'] ?? '')),
            'label_image'   => trim((string) ($input['label_image'] ?? '')),
            'leaflet'       => trim((string) ($input['leaflet'] ?? '')),
            'image_alt'     => trim((string) ($input['image_alt'] ?? '')),
            'description'   => trim((string) ($input['description'] ?? '')),
            'composition'   => self::pairs($compositionInput ?? []),
            'seo'           => [
                'title'       => trim((string) ($input['seo']['title'] ?? '')),
                'description' => trim((string) ($input['seo']['description'] ?? '')),
            ],
            'created'       => $created ?? $now,
            'updated'       => $now,
        ];

        if ($index === null) {
            $rows[] = $product;
        } else {
            $rows[$index] = $product;
        }

        Store::write('products', $rows);
        self::$all = null;

        return [];
    }

    /** Delete by slug. Refuses to remove the last published product. */
    public static function delete(string $slug): bool
    {
        $rows = array_values(array_filter(
            self::all(),
            static fn(array $p): bool => ($p['slug'] ?? '') !== $slug
        ));

        if (count($rows) === count(self::all())) {
            return false;
        }

        Store::write('products', $rows);
        self::$all = null;

        return true;
    }

    /** Trim a textarea into a clean list of paragraphs or bullets. */
    private static function lines(mixed $value): array
    {
        if (is_string($value)) {
            $value = preg_split('/\R/', $value) ?: [];
        }
        if (!is_array($value)) {
            return [];
        }

        return array_values(array_filter(array_map(
            static fn($line): string => trim((string) $line),
            $value
        ), static fn(string $line): bool => $line !== ''));
    }

    /** Keep only composition rows that have both a parameter and a value. */
    private static function pairs(mixed $value): array
    {
        if (!is_array($value)) {
            return [];
        }

        $rows = [];
        foreach ($value as $row) {
            $parameter = trim((string) ($row['parameter'] ?? ''));
            $amount    = trim((string) ($row['value'] ?? ''));
            if ($parameter !== '' && $amount !== '') {
                $rows[] = ['parameter' => $parameter, 'value' => $amount];
            }
        }

        return $rows;
    }
}
