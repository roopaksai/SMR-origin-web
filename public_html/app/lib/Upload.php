<?php
/**
 * Image upload pipeline.
 *
 * One upload produces a display image and a thumbnail, both resized and
 * converted to WebP where the server supports it. That permanently fixes the
 * multi-megabyte photos the old site shipped.
 */

declare(strict_types=1);

final class Upload
{
    private const MAX_BYTES = 8 * 1024 * 1024;
    private const MAX_EDGE  = 1600;
    private const THUMB     = 400;
    private const TYPES     = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    /** @return array{image?:string,thumb?:string,error?:string} */
    public static function image(array $file, string $slug): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return [];
        }

        if (($file['error'] ?? 0) !== UPLOAD_ERR_OK) {
            return ['error' => 'The upload failed (code ' . $file['error'] . ').'];
        }

        if (($file['size'] ?? 0) > self::MAX_BYTES) {
            return ['error' => 'Images must be smaller than 8 MB.'];
        }

        if (!is_uploaded_file((string) $file['tmp_name'])) {
            return ['error' => 'That upload could not be verified.'];
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file((string) $file['tmp_name']);
        if (!isset(self::TYPES[$mime])) {
            return ['error' => 'Only JPG, PNG, WebP or GIF images are allowed.'];
        }

        $source = @imagecreatefromstring((string) file_get_contents((string) $file['tmp_name']));
        if ($source === false) {
            return ['error' => 'That image could not be read.'];
        }

        $webp = function_exists('imagewebp') && (gd_info()['WebP Support'] ?? false);

        return self::storeImage($source, $slug, $webp);
    }

    /**
     * Upload a second image (for example a product label) for the same
     * product. Uses a unique filename so it cannot overwrite the main image.
     *
     * @return array{image?:string,thumb?:string,error?:string}
     */
    public static function imageVariant(array $file, string $slug, string $variant): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return [];
        }

        if (($file['error'] ?? 0) !== UPLOAD_ERR_OK) {
            return ['error' => 'The upload failed (code ' . $file['error'] . ').'];
        }

        if (($file['size'] ?? 0) > self::MAX_BYTES) {
            return ['error' => 'Images must be smaller than 8 MB.'];
        }

        if (!is_uploaded_file((string) $file['tmp_name'])) {
            return ['error' => 'That upload could not be verified.'];
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file((string) $file['tmp_name']);
        if (!isset(self::TYPES[$mime])) {
            return ['error' => 'Only JPG, PNG, WebP or GIF images are allowed.'];
        }

        $source = @imagecreatefromstring((string) file_get_contents((string) $file['tmp_name']));
        if ($source === false) {
            return ['error' => 'That image could not be read.'];
        }

        $webp = function_exists('imagewebp') && (gd_info()['WebP Support'] ?? false);
        $slug = preg_replace('/[^a-z0-9\-]/', '', strtolower($slug)) ?: 'product';
        $tag  = preg_replace('/[^a-z0-9\-]/', '', strtolower($variant)) ?: 'image';

        return self::storeImage($source, $slug . '-' . $tag, $webp);
    }

    /** Save a resized main + thumb for an already verified image source. */
    private static function storeImage(GdImage $source, string $base, bool $webp): array
    {
        $dir = WEB_ROOT . '/uploads/products';
        if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
            imagedestroy($source);

            return ['error' => 'Cannot create the uploads folder. Check permissions.'];
        }

        $ext  = $webp ? 'webp' : 'jpg';
        $main  = $base . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
        $thumb = $base . '-' . bin2hex(random_bytes(3)) . '-thumb.' . $ext;

        self::saveResized($source, $dir . '/' . $main, self::MAX_EDGE, $webp);
        self::saveResized($source, $dir . '/' . $thumb, self::THUMB, $webp);
        imagedestroy($source);

        return [
            'image' => 'uploads/products/' . $main,
            'thumb' => 'uploads/products/' . $thumb,
        ];
    }

    /** Store a leaflet PDF. Returns a site-relative path. */
    public static function pdf(array $file, string $slug): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return [];
        }

        if (($file['error'] ?? 0) !== UPLOAD_ERR_OK) {
            return ['error' => 'The upload failed (code ' . $file['error'] . ').'];
        }

        if (($file['size'] ?? 0) > 12 * 1024 * 1024) {
            return ['error' => 'PDFs must be smaller than 12 MB.'];
        }

        if (!is_uploaded_file((string) $file['tmp_name'])) {
            return ['error' => 'That upload could not be verified.'];
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file((string) $file['tmp_name']);
        if (!in_array($mime, ['application/pdf', 'application/x-pdf'], true)) {
            return ['error' => 'Only PDF files are allowed for leaflets.'];
        }

        $dir = WEB_ROOT . '/uploads/leaflets';
        if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
            return ['error' => 'Cannot create the uploads folder. Check permissions.'];
        }

        $slug = preg_replace('/[^a-z0-9\-]/', '', strtolower($slug)) ?: 'product';
        $name = $slug . '-' . bin2hex(random_bytes(4)) . '.pdf';

        if (!move_uploaded_file((string) $file['tmp_name'], $dir . '/' . $name)) {
            return ['error' => 'The leaflet could not be saved.'];
        }

        return ['file' => 'uploads/leaflets/' . $name];
    }

    /** Fit inside a square box, keep the aspect ratio, flatten transparency to white. */
    private static function saveResized(GdImage $source, string $target, int $max, bool $webp): void
    {
        $width  = imagesx($source);
        $height = imagesy($source);
        $scale  = min(1, $max / max($width, $height));
        $newW   = max(1, (int) round($width * $scale));
        $newH   = max(1, (int) round($height * $scale));

        $canvas = imagecreatetruecolor($newW, $newH);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $newW, $newH, $width, $height);

        if ($webp) {
            imagewebp($canvas, $target, 82);
        } else {
            imagejpeg($canvas, $target, 85);
        }

        imagedestroy($canvas);
    }
}
