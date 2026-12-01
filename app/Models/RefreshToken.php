<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * Stores hashed rotating refresh tokens with family-level reuse detection.
 */
#[Fillable([
    'tokenable_type',
    'tokenable_id',
    'audience',
    'family_id',
    'token_hash',
    'jti',
    'ip_address',
    'user_agent',
    'expires_at',
    'revoked_at',
])]
class RefreshToken extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    /**
     * The authenticatable model (User, DeliveryBoy, or Customer) owning this refresh token.
     */
    public function tokenable(): MorphTo
    {
        return $this->morphTo();
    }

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    public function isRevoked(): bool
    {
        return $this->revoked_at !== null;
    }
}
