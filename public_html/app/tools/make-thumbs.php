<?php
/**
 * Build small WebP copies of the gallery photos.
 *
 * Run once after adding photos:
 *   php app/tools/make-thumbs.php
 *
 * Output: images/img_gal/_thumbs/<folder>/<name>.webp at 720 px max edge.
 * The gallery falls back to the original file when a thumb is missing, so a
 * forgotten run never breaks the page.
 */

declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

$folders = ['opening', 'events'];
$maxEdge = 720;
$quality = 78;

$webp = function_exists('imagewebp') && (gd_info()['WebP Support'] ?? false);
if (!$webp) {
    fwrite(STDERR, "This PHP build has no WebP support. Thumbs were not created.\n");
    exit(1);
}

$made = 0;
$skipped = 0;

foreach ($folders as $folder) {
    $source = WEB_ROOT . '/images/img_gal/' . $folder;
    $target = WEB_ROOT . '/images/img_gal/_thumbs/' . $folder;

    if (!is_dir($source)) {
        continue;
    }
    if (!is_dir($target) && !mkdir($target, 0755, true)) {
        fwrite(STDERR, "Cannot create $target\n");
        exit(1);
    }

    foreach (glob($source . '/*.{jpg,jpeg,png,JPG,JPEG,PNG}', GLOB_BRACE) ?: [] as $path) {
        $name = pathinfo($path, PATHINFO_FILENAME);
        $dest = $target . '/' . $name . '.webp';

        // Rebuild when the original is newer than the thumb.
        if (is_file($dest) && filemtime($dest) >= filemtime($path)) {
            $skipped++;
            continue;
        }

        $image = @imagecreatefromstring((string) file_get_contents($path));
        if ($image === false) {
            fwrite(STDERR, "Skipped (unreadable): $path\n");
            continue;
        }

        $width  = imagesx($image);
        $height = imagesy($image);
        $scale  = min(1, $maxEdge / max($width, $height));
        $newW   = max(1, (int) round($width * $scale));
        $newH   = max(1, (int) round($height * $scale));

        $canvas = imagecreatetruecolor($newW, $newH);
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $newW, $newH, $width, $height);
        imagewebp($canvas, $dest, $quality);
        imagedestroy($canvas);
        imagedestroy($image);

        $made++;
    }
}

echo "Thumbs written: $made, already current: $skipped\n";
