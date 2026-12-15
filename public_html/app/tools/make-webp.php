<?php
/**
 * One-off WebP conversion for the large photos used by the public pages.
 * Run from the project root: php app/tools/make-webp.php
 *
 * Writes a .webp next to each original and leaves the original untouched, so
 * any reference that still points at the JPG keeps working.
 */

declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

$files = [
    'images/big_2star_prod.png',
    'images/big_emerald_prod.png',
    'images/big_smr_mag_prod.png',
    'images/big_smrboron_prod.png',
    'images/big_smrzinc_prod.png',
    'images/big_ultramax_prod.png',
    'images/big_zest_prod.png',
];

$webp = function_exists('imagewebp') && (gd_info()['WebP Support'] ?? false);
if (!$webp) {
    fwrite(STDERR, "This PHP build has no WebP support.\n");
    exit(1);
}

$maxEdge = 1800;

foreach ($files as $relative) {
    $path = WEB_ROOT . '/' . $relative;

    if (!is_file($path)) {
        fwrite(STDERR, "Missing: $relative\n");
        continue;
    }

    $image = @imagecreatefromstring((string) file_get_contents($path));
    if ($image === false) {
        fwrite(STDERR, "Unreadable: $relative\n");
        continue;
    }

    $width  = imagesx($image);
    $height = imagesy($image);
    $scale  = min(1, $maxEdge / max($width, $height));
    $newW   = max(1, (int) round($width * $scale));
    $newH   = max(1, (int) round($height * $scale));

    $canvas = imagecreatetruecolor($newW, $newH);
    imagecopyresampled($canvas, $image, 0, 0, 0, 0, $newW, $newH, $width, $height);

    $target = preg_replace('/\.(jpe?g|png)$/i', '.webp', $path);
    imagewebp($canvas, $target, 80);

    imagedestroy($canvas);
    imagedestroy($image);

    printf("%-28s %6d KB -> %6d KB\n", $relative, (int) (filesize($path) / 1024), (int) (filesize($target) / 1024));
}
