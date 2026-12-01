<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\ProductWeightOptionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'product_id',
    'weight_label',
    'weight_in_kg',
    'price',
    'is_custom_price',
    'is_enabled',
])]
class ProductWeightOption extends Model
{
    /** @use HasFactory<ProductWeightOptionFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'weight_in_kg' => 'decimal:3',
            'price' => 'decimal:2',
            'is_custom_price' => 'boolean',
            'is_enabled' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
