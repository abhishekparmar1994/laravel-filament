<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Native HS256 JWT issuer and verifier with strict audience and expiration checks.
 */
class JwtService
{
    /**
     * Issue a signed HS256 access JWT for the given authenticatable actor and audience.
     *
     * @return array{token: string, jti: string, expires_at: int, expires_in: int}
     */
    public function issueAccessToken(
        Authenticatable $actor,
        string $audience,
        int $tokenVersion = 1,
        ?string $jti = null,
    ): array {
        $now = time();
        $ttl = max(60, (int) config('jwt.access_ttl_seconds', 900));
        $expiresAt = $now + $ttl;
        $tokenId = $jti ?? (string) Str::uuid();

        $header = [
            'alg' => 'HS256',
            'typ' => 'JWT',
        ];

        $payload = [
            'iss' => (string) config('jwt.issuer', config('app.url')),
            'aud' => $audience,
            'sub' => (string) $actor->getAuthIdentifier(),
            'jti' => $tokenId,
            'tv' => $tokenVersion,
            'iat' => $now,
            'nbf' => $now,
            'exp' => $expiresAt,
        ];

        $encodedHeader = $this->base64UrlEncode((string) json_encode($header, JSON_THROW_ON_ERROR));
        $encodedPayload = $this->base64UrlEncode((string) json_encode($payload, JSON_THROW_ON_ERROR));
        $signature = hash_hmac('sha256', "{$encodedHeader}.{$encodedPayload}", $this->signingKey(), true);

        return [
            'token' => "{$encodedHeader}.{$encodedPayload}.".$this->base64UrlEncode($signature),
            'jti' => $tokenId,
            'expires_at' => $expiresAt,
            'expires_in' => $ttl,
        ];
    }

    /**
     * Decode and cryptographically verify an access JWT against the expected audience.
     *
     * @return array<string, mixed>
     *
     * @throws RuntimeException When the token is malformed, tampered, expired, or wrong audience.
     */
    public function decodeAndVerify(string $token, string $expectedAudience): array
    {
        $segments = explode('.', $token);

        if (count($segments) !== 3) {
            throw new RuntimeException('Malformed JWT structure.');
        }

        [$encodedHeader, $encodedPayload, $encodedSignature] = $segments;

        $header = json_decode($this->base64UrlDecode($encodedHeader), true);
        $payload = json_decode($this->base64UrlDecode($encodedPayload), true);

        if (! is_array($header) || ! is_array($payload)) {
            throw new RuntimeException('Invalid JWT JSON payload.');
        }

        if (($header['alg'] ?? null) !== 'HS256' || ($header['typ'] ?? null) !== 'JWT') {
            throw new RuntimeException('Unsupported JWT algorithm.');
        }

        $expectedSignature = $this->base64UrlEncode(
            hash_hmac('sha256', "{$encodedHeader}.{$encodedPayload}", $this->signingKey(), true),
        );

        if (! hash_equals($expectedSignature, $encodedSignature)) {
            throw new RuntimeException('Invalid JWT signature.');
        }

        $now = time();
        $leeway = max(0, (int) config('jwt.leeway_seconds', 5));

        if (($payload['aud'] ?? null) !== $expectedAudience) {
            throw new RuntimeException('JWT audience mismatch.');
        }

        if (($payload['iss'] ?? null) !== (string) config('jwt.issuer', config('app.url'))) {
            throw new RuntimeException('JWT issuer mismatch.');
        }

        if (! isset($payload['sub'], $payload['exp'], $payload['nbf'])) {
            throw new RuntimeException('Missing required JWT claims.');
        }

        if ((int) $payload['nbf'] > ($now + $leeway)) {
            throw new RuntimeException('JWT is not active yet.');
        }

        if ((int) $payload['exp'] < ($now - $leeway)) {
            throw new RuntimeException('JWT has expired.');
        }

        return $payload;
    }

    private function signingKey(): string
    {
        $secret = (string) config('jwt.secret', '');

        if (str_starts_with($secret, 'base64:')) {
            $decoded = base64_decode(substr($secret, 7), true);

            if ($decoded !== false && $decoded !== '') {
                return $decoded;
            }
        }

        if ($secret === '') {
            throw new RuntimeException('JWT signing secret is not configured.');
        }

        return $secret;
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $value): string
    {
        $remainder = strlen($value) % 4;

        if ($remainder > 0) {
            $value .= str_repeat('=', 4 - $remainder);
        }

        $decoded = base64_decode(strtr($value, '-_', '+/'), true);

        if ($decoded === false) {
            throw new RuntimeException('Invalid base64url segment.');
        }

        return $decoded;
    }
}
