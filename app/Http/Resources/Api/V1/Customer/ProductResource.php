<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\V1\Customer;

use App\Models\Product;
use App\Models\ProductWeightOption;
use App\Support\MediaUrl;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Product
 */
class ProductResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $today = (float) $this->base_price_per_kg;
        $yesterday = (float) $this->yesterday_price_per_kg;
        $pctChange = $yesterday > 0 ? round((($today - $yesterday) / $yesterday) * 100, 2) : 0.0;

        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'category_name' => $this->category?->name,
            'name_en' => $this->name_en,
            'name_local' => $this->name_local,
            'slug' => $this->slug,
            'short_description' => $this->short_description,
            'freshness_note' => $this->freshness_note,
            'image_url' => MediaUrl::resolve($this->image_url),
            'unit' => $this->unit,
            'base_price_per_kg' => $today,
            'yesterday_price_per_kg' => $yesterday,
            'price_change_percent' => $pctChange,
            'current_stock' => (float) $this->current_stock,
            'in_stock' => $this->isInStockFor(0.25),
            'is_featured' => $this->is_featured,
            'weight_options' => $this->whenLoaded(
                'weightOptions',
                fn () => $this->weightOptions
                    ->where('is_enabled', true)
                    ->map(fn (ProductWeightOption $opt): array => [
                        'id' => $opt->id,
                        'weight_label' => $opt->weight_label,
                        'weight_in_kg' => (float) $opt->weight_in_kg,
                        'price' => (float) $opt->price,
                        'in_stock' => $this->isInStockFor((float) $opt->weight_in_kg),
                    ])
                    ->values()
                    ->all(),
            ),
        ];
    }
}
