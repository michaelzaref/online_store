<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class ImageUrl
{
    /** @var list<int> */
    public const WIDTHS = [96, 480, 800, 1200];

    public static function asset(string $path): string
    {
        return asset('storage/'.$path);
    }

    public static function thumbUrl(string $path): ?string
    {
        $disk = Storage::disk('public');
        $dir = pathinfo($path, PATHINFO_DIRNAME);
        $base = pathinfo($path, PATHINFO_FILENAME);
        $variant = ($dir !== '.' ? $dir.'/' : '').$base.'-96w.webp';

        return $disk->exists($variant) ? asset('storage/'.$variant) : null;
    }

    /**
     * @return array{srcset: string, fallback: string, width: ?int, height: ?int, webp: ?string}
     */
    public static function variants(string $path, ?int $maxWidth = null): array
    {
        $disk = Storage::disk('public');
        $dir = pathinfo($path, PATHINFO_DIRNAME);
        $base = pathinfo($path, PATHINFO_FILENAME);
        $srcset = [];
        $width = null;
        $height = null;

        foreach (self::WIDTHS as $w) {
            if ($maxWidth !== null && $w > $maxWidth) {
                continue;
            }

            $variant = ($dir !== '.' ? $dir.'/' : '').$base.'-'.$w.'w.webp';
            if ($disk->exists($variant)) {
                $srcset[] = asset('storage/'.$variant).' '.$w.'w';
            }
        }

        $fullWebp = ($dir !== '.' ? $dir.'/' : '').$base.'.webp';
        $fallback = $disk->exists($fullWebp)
            ? asset('storage/'.$fullWebp)
            : self::asset($path);

        if ($disk->exists($fullWebp)) {
            [$width, $height] = self::dimensions($disk->path($fullWebp));
        } elseif ($disk->exists($path)) {
            [$width, $height] = self::dimensions($disk->path($path));
        }

        return [
            'srcset' => implode(', ', $srcset),
            'fallback' => $fallback,
            'width' => $width,
            'height' => $height,
            'webp' => $disk->exists($fullWebp) ? asset('storage/'.$fullWebp) : null,
        ];
    }

    public static function preloadUrl(string $path): ?string
    {
        $variants = self::variants($path);

        if ($variants['srcset'] !== '') {
            foreach (array_reverse(self::WIDTHS) as $w) {
                $dir = pathinfo($path, PATHINFO_DIRNAME);
                $base = pathinfo($path, PATHINFO_FILENAME);
                $variant = ($dir !== '.' ? $dir.'/' : '').$base.'-'.$w.'w.webp';
                if (Storage::disk('public')->exists($variant)) {
                    return asset('storage/'.$variant);
                }
            }
        }

        return $variants['webp'];
    }

    /**
     * @return array{0: ?int, 1: ?int}
     */
    private static function dimensions(string $absolutePath): array
    {
        $size = @getimagesize($absolutePath);

        return $size ? [(int) $size[0], (int) $size[1]] : [null, null];
    }
}
