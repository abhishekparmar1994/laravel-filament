<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Models\RefreshToken;
use App\Support\JwtService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Issues, rotates, and revokes paired Access JWT + Refresh Tokens with family reuse detection.
 */
class RefreshTokenService
{
    public function __construct(
        private readonly JwtService $jwtService,
    ) {}

    /**
     * Issue a new Access JWT and opaque Refresh Token persisted hashed in the database.
     *
     * @return array{access_token: string, refresh_token: string, expires_in: int, jti: string}
     */
    public function issuePair(
        Authenticatable $actor,
        string $audience,
        ?Request $request = null,
        ?string $familyId = null,
    ): array {
        $tokenVersion = (int) ($actor->getAttribute('token_version') ?? 1);
        $jwt = $this->jwtService->issueAccessToken($actor, $audience, $tokenVersion);
        $rawRefresh = bin2hex(random_bytes(40));

        RefreshToken::query()->create([
            'tokenable_type' => $actor::class,
            'tokenable_id' => $actor->getAuthIdentifier(),
            'audience' => $audience,
            'family_id' => $familyId ?? (string) Str::uuid(),
            'token_hash' => hash('sha256', $rawRefresh),
            'jti' => $jwt['jti'],
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent() ? Str::limit((string) $request->userAgent(), 500, '') : null,
            'expires_at' => now()->addDays(max(1, (int) config('jwt.refresh_ttl_days', 30))),
        ]);

        return [
            'access_token' => $jwt['token'],
            'refresh_token' => $rawRefresh,
            'expires_in' => $jwt['expires_in'],
            'jti' => $jwt['jti'],
        ];
    }

    /**
     * Validate and rotate a refresh token, revoking the entire family on token reuse.
     *
     * @return array{actor: Authenticatable, access_token: string, refresh_token: string, expires_in: int}
     *
     * @throws AuthenticationException
     */
    public function rotate(string $rawRefreshToken, string $expectedAudience, ?Request $request = null): array
    {
        if ($rawRefreshToken === '') {
            throw new AuthenticationException('Missing refresh token.');
        }

        $tokenHash = hash('sha256', $rawRefreshToken);

        $outcome = DB::transaction(function () use ($tokenHash, $expectedAudience, $request): array {
            $record = RefreshToken::query()
                ->where('token_hash', $tokenHash)
                ->lockForUpdate()
                ->first();

            if (! $record instanceof RefreshToken || $record->audience !== $expectedAudience) {
                return ['error' => 'Invalid refresh token.'];
            }

            // Persist family revocation inside a committed transaction before throwing.
            if ($record->isRevoked()) {
                RefreshToken::query()
                    ->where('family_id', $record->family_id)
                    ->whereNull('revoked_at')
                    ->update(['revoked_at' => now()]);

                return ['error' => 'Refresh token reuse detected. Please sign in again.'];
            }

            if ($record->isExpired()) {
                $record->forceFill(['revoked_at' => now()])->save();

                return ['error' => 'Refresh token has expired.'];
            }

            $actor = $record->tokenable;

            if (! $actor instanceof Authenticatable || ! $this->isActorActive($actor)) {
                $record->forceFill(['revoked_at' => now()])->save();

                return ['error' => 'Account is inactive or unavailable.'];
            }

            $record->forceFill(['revoked_at' => now()])->save();

            $pair = $this->issuePair($actor, $expectedAudience, $request, $record->family_id);

            return [
                'actor' => $actor,
                'access_token' => $pair['access_token'],
                'refresh_token' => $pair['refresh_token'],
                'expires_in' => $pair['expires_in'],
            ];
        });

        if (isset($outcome['error'])) {
            throw new AuthenticationException((string) $outcome['error']);
        }

        return $outcome;
    }

    /**
     * Revoke a single refresh token if present.
     */
    public function revoke(?string $rawRefreshToken): void
    {
        if (! is_string($rawRefreshToken) || $rawRefreshToken === '') {
            return;
        }

        RefreshToken::query()
            ->where('token_hash', hash('sha256', $rawRefreshToken))
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);
    }

    /**
     * Revoke all active refresh tokens and invalidate existing access JWTs for an actor.
     */
    public function revokeAllFor(Model $actor): void
    {
        DB::transaction(function () use ($actor): void {
            if (Schema::hasColumn($actor->getTable(), 'token_version')) {
                $actor->newQuery()->whereKey($actor->getKey())->increment('token_version');
                $actor->refresh();
            }

            RefreshToken::query()
                ->where('tokenable_type', $actor::class)
                ->where('tokenable_id', $actor->getKey())
                ->whereNull('revoked_at')
                ->update(['revoked_at' => now()]);
        });
    }

    private function isActorActive(Authenticatable $actor): bool
    {
        if ($actor instanceof Model) {
            if ($actor->getAttribute('is_active') === false) {
                return false;
            }

            if ($actor->getAttribute('status') === 'blocked') {
                return false;
            }
        }

        return true;
    }
}
