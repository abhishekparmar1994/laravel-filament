<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\LogsModelActivity;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'category_id',
    'name_en',
    'name_local',
    'slug',
    'sku',
    'short_description',
    'freshness_note',
    'image_url',
    'unit',
    'base_price_per_kg',
    'yesterday_price_per_kg',
    'opening_stock',
    'current_stock',
    'low_stock_threshold',
    'allow_out_of_stock_order',
    'is_active',
    'is_featured',
])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory, LogsModelActivity, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'base_price_per_kg' => 'decimal:2',
            'yesterday_price_per_kg' => 'decimal:2',
            'opening_stock' => 'decimal:2',
            'current_stock' => 'decimal:2',
            'low_stock_threshold' => 'decimal:2',
            'allow_out_of_stock_order' => 'boolean',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function weightOptions(): HasMany
    {
        return $this->hasMany(ProductWeightOption::class)->orderBy('weight_in_kg');
    }

    public function dailyPrices(): HasMany
    {
        return $this->hasMany(DailyPrice::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Determine whether this product can currently be ordered for the requested kg weight.
     */
    public function isInStockFor(float $requiredKg = 0.0): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->allow_out_of_stock_order) {
            return true;
        }

        return (float) $this->current_stock > 0 && (float) $this->current_stock >= $requiredKg;
    }

    /**
     * Check whether remaining stock has fallen at or below the low-stock threshold.
     */
    public function isLowStock(): bool
    {
        return (float) $this->current_stock <= (float) $this->low_stock_threshold;
    }
}
