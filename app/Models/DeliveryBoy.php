<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use Database\Factories\DeliveryBoyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

#[Fillable([
    'name',
    'mobile',
    'password',
    'photo_url',
    'vehicle_type',
    'vehicle_number',
    'assigned_area_ids',
    'is_active',
    'status',
    'fcm_token',
    'last_login_at',
])]
#[Hidden(['password'])]
class DeliveryBoy extends Authenticatable
{
    /** @use HasFactory<DeliveryBoyFactory> */
    use HasFactory, LogsModelActivity;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'assigned_area_ids' => 'array',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'token_version' => 'integer',
        ];
    }

    public function deliveryAreas(): HasMany
    {
        return $this->hasMany(DeliveryArea::class, 'assigned_delivery_boy_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'delivery_boy_id');
    }

    public function cashSettlements(): HasMany
    {
        return $this->hasMany(CashSettlement::class, 'delivery_boy_id');
    }

    public function refreshTokens(): MorphMany
    {
        return $this->morphMany(RefreshToken::class, 'tokenable');
    }

    public function isAvailableForDispatch(): bool
    {
        return $this->is_active && $this->status === 'active';
    }
}
