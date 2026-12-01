<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Generates lightweight PNG category and vegetable placeholder artwork on the public storage disk.
 */
class ReferenceImageGenerator
{
    /**
     * Ensure a 400x400 PNG asset exists on the public disk and return its relative path.
     *
     * @param  array{0: int, 1: int, 2: int}  $bgRgb
     * @param  array{0: int, 1: int, 2: int}  $accentRgb
     */
    public static function ensurePng(
        string $relativePath,
        string $title,
        string $badge,
        array $bgRgb,
        array $accentRgb,
    ): string {
        $disk = Storage::disk('public');

        if ($disk->exists($relativePath)) {
            return $relativePath;
        }

        $disk->makeDirectory(dirname($relativePath));

        if (! extension_loaded('gd')) {
            return $relativePath;
        }

        $size = 400;
        $img = imagecreatetruecolor($size, $size);

        if ($img === false) {
            return $relativePath;
        }

        imageantialias($img, true);

        $bg = imagecolorallocate($img, $bgRgb[0], $bgRgb[1], $bgRgb[2]);
        $accent = imagecolorallocate($img, $accentRgb[0], $accentRgb[1], $accentRgb[2]);
        $soft = imagecolorallocate(
            $img,
            min(255, $bgRgb[0] + 18),
            min(255, $bgRgb[1] + 18),
            min(255, $bgRgb[2] + 18),
        );
        $white = imagecolorallocate($img, 255, 255, 255);
        $dark = imagecolorallocate($img, 24, 34, 28);

        if ($bg === false || $accent === false || $soft === false || $white === false || $dark === false) {
            imagedestroy($img);

            return $relativePath;
        }

        imagefill($img, 0, 0, $bg);
        imagefilledellipse($img, 200, 165, 210, 210, $soft);
        imagefilledellipse($img, 200, 165, 160, 160, $accent);

        // Leaf accent highlight on the center produce medallion
        imagefilledellipse($img, 245, 95, 58, 30, $white);

        $badgeText = strtoupper(substr($badge, 0, 3));
        $badgeWidth = strlen($badgeText) * imagefontwidth(5);
        imagestring($img, 5, (int) ((400 - $badgeWidth) / 2), 157, $badgeText, $white);

        // Bottom caption strip
        imagefilledrectangle($img, 28, 302, 372, 366, $white);
        $caption = substr($title, 0, 26);
        $captionWidth = strlen($caption) * imagefontwidth(4);
        imagestring($img, 4, (int) max(36, (400 - $captionWidth) / 2), 326, $caption, $dark);

        ob_start();
        imagepng($img);
        $binary = (string) ob_get_clean();
        imagedestroy($img);

        if ($binary !== '') {
            $disk->put($relativePath, $binary);
        }

        return $relativePath;
    }
}
