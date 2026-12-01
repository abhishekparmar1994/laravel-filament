<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Cookie;

/**
 * Builds HttpOnly, environment-aware Secure, SameSite cookies for JWT and Refresh Tokens.
 */
class JwtCookieFactory
{
    /**
     * All JWT and refresh cookie names excluded from Laravel cookie encryption.
     *
     * @var array<int, string>
     */
    public const COOKIE_NAMES = [
        'admin_jwt',
        'admin_refresh',
        'driver_access_token',
        'driver_refresh_token',
        'customer_access_token',
        'customer_refresh_token',
    ];

    /**
     * Build both the Access JWT and Refresh Token cookies for the given audience.
     *
     * @return array<int, Cookie>
     */
    public static function makePair(
        string $audience,
        string $accessToken,
        string $refreshToken,
        ?Request $request = null,
    ): array {
        $config = config("jwt.cookies.{$audience}");
        $accessMinutes = max(1, (int) ceil(((int) config('jwt.access_ttl_seconds', 900)) / 60));
        $refreshMinutes = max(60, ((int) config('jwt.refresh_ttl_days', 30)) * 24 * 60);

        return [
            static::makeCookie((string) $config['access'], $accessToken, $accessMinutes, (string) $config['same_site'], $request),
            static::makeCookie((string) $config['refresh'], $refreshToken, $refreshMinutes, (string) $config['same_site'], $request),
        ];
    }

    /**
     * Build expired cookies to clear JWT and Refresh Tokens on logout.
     *
     * @return array<int, Cookie>
     */
    public static function forgetPair(string $audience, ?Request $request = null): array
    {
        $config = config("jwt.cookies.{$audience}");

        return [
            static::makeCookie((string) $config['access'], '', -60, (string) $config['same_site'], $request),
            static::makeCookie((string) $config['refresh'], '', -60, (string) $config['same_site'], $request),
        ];
    }

    /**
     * List all JWT and refresh cookie names across all audiences (for EncryptCookies exclusion).
     *
     * @return array<int, string>
     */
    public static function allCookieNames(): array
    {
        $names = [];

        foreach ((array) config('jwt.cookies', []) as $pair) {
            if (is_array($pair)) {
                $names[] = (string) ($pair['access'] ?? '');
                $names[] = (string) ($pair['refresh'] ?? '');
            }
        }

        return array_values(array_filter($names));
    }

    private static function makeCookie(
        string $name,
        string $value,
        int $minutes,
        string $sameSite,
        ?Request $request = null,
    ): Cookie {
        $configuredSecure = config('jwt.cookie_secure');
        $isSecure = $configuredSecure !== null
            ? filter_var($configuredSecure, FILTER_VALIDATE_BOOLEAN)
            : (($request?->isSecure() ?? false) || app()->isProduction());

        $expires = $minutes > 0 ? time() + ($minutes * 60) : time() - 3600;

        return new Cookie(
            name: $name,
            value: $value,
            expire: $expires,
            path: (string) config('jwt.cookie_path', '/'),
            domain: config('jwt.cookie_domain'),
            secure: $isSecure,
            httpOnly: true,
            raw: false,
            sameSite: $sameSite,
        );
    }
}
