<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class ImageOptimizer
{
    public static function optimize(string $relativePath): bool
    {
        $disk = Storage::disk('public');

        if (! $disk->exists($relativePath)) {
            return false;
        }

        if (! function_exists('imagewebp')) {
            return false;
        }

        $absolute = $disk->path($relativePath);
        $image = self::loadImage($absolute);

        if (! $image) {
            return false;
        }

        $image = self::toTrueColor($image);

        $width = imagesx($image);
        $height = imagesy($image);
        $dir = pathinfo($relativePath, PATHINFO_DIRNAME);
        $base = pathinfo($relativePath, PATHINFO_FILENAME);

        self::saveWebp($image, $disk->path(($dir !== '.' ? $dir.'/' : '').$base.'.webp'), 82);

        foreach (ImageUrl::WIDTHS as $targetWidth) {
            if ($width <= $targetWidth && $targetWidth !== 96) {
                continue;
            }

            $resized = $width <= $targetWidth
                ? $image
                : self::resize($image, $width, $height, $targetWidth);
            $variant = ($dir !== '.' ? $dir.'/' : '').$base.'-'.$targetWidth.'w.webp';
            self::saveWebp($resized, $disk->path($variant), $targetWidth === 96 ? 75 : 80);
            if ($resized !== $image) {
                imagedestroy($resized);
            }
        }

        imagedestroy($image);

        return true;
    }

    public static function optimizeDirectory(string $directory = ''): int
    {
        $disk = Storage::disk('public');
        $count = 0;

        foreach ($disk->allFiles($directory) as $file) {
            if (! preg_match('/\.(jpe?g|png)$/i', $file)) {
                continue;
            }

            if (preg_match('/-\d+w\.webp$/', $file) || preg_match('/\.webp$/', $file)) {
                continue;
            }

            if (self::optimize($file)) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * @return \GdImage|false
     */
    private static function loadImage(string $path)
    {
        $type = @exif_imagetype($path);

        return match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => @imagecreatefromwebp($path),
            default => false,
        };
    }

    /**
     * @param \GdImage $image
     */
    private static function resize($image, int $width, int $height, int $targetWidth): \GdImage
    {
        $targetHeight = (int) round($height * ($targetWidth / $width));
        $resized = imagecreatetruecolor($targetWidth, $targetHeight);
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        imagecopyresampled($resized, $image, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

        return $resized;
    }

    /**
     * @param \GdImage $image
     */
    private static function toTrueColor($image): \GdImage
    {
        if (imageistruecolor($image)) {
            imagealphablending($image, false);
            imagesavealpha($image, true);

            return $image;
        }

        $width = imagesx($image);
        $height = imagesy($image);
        $converted = imagecreatetruecolor($width, $height);
        imagealphablending($converted, false);
        imagesavealpha($converted, true);
        imagecopy($converted, $image, 0, 0, 0, 0, $width, $height);
        imagedestroy($image);

        return $converted;
    }

    /**
     * @param \GdImage $image
     */
    private static function saveWebp($image, string $path, int $quality): void
    {
        $dir = dirname($path);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        imagewebp($image, $path, $quality);
    }
}
