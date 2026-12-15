<?php
/**
 * Product categories. The navigation, the products page and the admin
 * dropdown all read from here — one edit updates all three.
 */

declare(strict_types=1);

final class Categories
{
    private static ?array $all = null;

    public static function all(): array
    {
        if (self::$all === null) {
            $rows = Store::read('categories');
            usort($rows, static fn(array $a, array $b): int =>
                [$a['order'] ?? 99, $a['name'] ?? ''] <=> [$b['order'] ?? 99, $b['name'] ?? '']
            );
            self::$all = $rows;
        }

        return self::$all;
    }

    public static function find(string $slug): ?array
    {
        foreach (self::all() as $category) {
            if (($category['slug'] ?? '') === $slug) {
                return $category;
            }
        }

        return null;
    }

    public static function name(string $slug): string
    {
        return self::find($slug)['name'] ?? '';
    }

    /** slug => name, for <select> inputs. */
    public static function options(): array
    {
        $options = [];
        foreach (self::all() as $category) {
            $options[(string) $category['slug']] = (string) $category['name'];
        }

        return $options;
    }

    public static function save(array $input): array
    {
        $errors = [];

        $name = trim((string) ($input['name'] ?? ''));
        if ($name === '') {
            $errors['name'] = 'Category name is required.';
        }

        $slug = str_slug((string) ($input['slug'] ?? '')) ?: str_slug($name);
        if ($slug === '') {
            $errors['slug'] = 'Cannot build a URL from that name.';
        }

        foreach (self::all() as $existing) {
            $isSelf = ($input['original_slug'] ?? null) === ($existing['slug'] ?? null);
            if (!$isSelf && ($existing['slug'] ?? '') === $slug) {
                $errors['slug'] = 'That URL is already used by another category.';
                break;
            }
        }

        if ($errors !== []) {
            return $errors;
        }

        $rows  = self::all();
        $index = null;

        foreach ($rows as $i => $existing) {
            if (($existing['slug'] ?? '') === ($input['original_slug'] ?? $slug)) {
                $index = $i;
                break;
            }
        }

        $category = [
            'slug'  => $slug,
            'name'  => $name,
            'order' => (int) ($input['order'] ?? 100),
        ];

        if ($index === null) {
            $rows[] = $category;
        } else {
            $rows[$index] = $category;
        }

        Store::write('categories', $rows);
        self::$all = null;

        return [];
    }

    /** Refuses to delete a category that still has products in it. */
    public static function delete(string $slug): bool
    {
        if (Products::countIn($slug) > 0) {
            return false;
        }

        $rows = array_values(array_filter(
            self::all(),
            static fn(array $c): bool => ($c['slug'] ?? '') !== $slug
        ));

        if (count($rows) === count(self::all())) {
            return false;
        }

        Store::write('categories', $rows);
        self::$all = null;

        return true;
    }
}
