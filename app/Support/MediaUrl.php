<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Resolves stored relative public-disk paths or external URLs into public HTTP URLs.
 */
class MediaUrl
{
    public static function resolve(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        $trimmed = trim($path);

        if (Str::startsWith($trimmed, ['http://', 'https://', 'data:'])) {
            return $trimmed;
        }

        return asset('storage/'.ltrim($trimmed, '/'));
    }
}
