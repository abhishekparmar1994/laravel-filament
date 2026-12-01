<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use Database\Factories\DeliveryAreaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'city',
    'pincode',
    'assigned_delivery_boy_id',
    'delivery_fee',
    'free_delivery_above',
    'is_active',
])]
class DeliveryArea extends Model
{
    /** @use HasFactory<DeliveryAreaFactory> */
    use HasFactory, LogsModelActivity;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'delivery_fee' => 'decimal:2',
            'free_delivery_above' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function assignedDeliveryBoy(): BelongsTo
    {
        return $this->belongsTo(DeliveryBoy::class, 'assigned_delivery_boy_id');
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class, 'area_id');
    }

    public function customerAddresses(): HasMany
    {
        return $this->hasMany(CustomerAddress::class, 'area_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'delivery_area_id');
    }
}
