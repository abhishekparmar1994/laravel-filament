<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\DailyPrice;
use App\Models\Product;
use App\Models\ProductWeightOption;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

/**
 * Updates daily vegetable prices in bulk and recalculates non-custom pack weights.
 */
class DailyPriceService
{
    /**
     * Apply bulk price updates for a date and recalculate non-custom weight option prices.
     *
     * @param  array<int, array{product_id: int, today_price: float|int|string, is_visible?: bool}>  $rows
     */
    public function updateBulkPrices(array $rows, ?string $date = null, ?int $userId = null): int
    {
        $targetDate = $date ?? now()->toDateString();
        $actorId = $userId ?? auth('web')->id();

        return DB::transaction(function () use ($rows, $targetDate, $actorId): int {
            $updated = 0;

            foreach ($rows as $row) {
                $product = Product::query()->whereKey((int) $row['product_id'])->lockForUpdate()->first();

                if (! $product instanceof Product) {
                    continue;
                }

                $todayPrice = round((float) $row['today_price'], 2);
                $isVisible = array_key_exists('is_visible', $row) ? (bool) $row['is_visible'] : true;

                $existingForDate = DailyPrice::query()
                    ->where('product_id', $product->id)
                    ->whereDate('date', $targetDate)
                    ->first();

                $yesterdayPrice = $existingForDate instanceof DailyPrice
                    ? (float) $existingForDate->yesterday_price
                    : (float) $product->base_price_per_kg;

                $pctChange = $yesterdayPrice > 0
                    ? round((($todayPrice - $yesterdayPrice) / $yesterdayPrice) * 100, 2)
                    : 0.0;

                if ($existingForDate instanceof DailyPrice) {
                    $existingForDate->forceFill([
                        'yesterday_price' => $yesterdayPrice,
                        'today_price' => $todayPrice,
                        'percentage_change' => $pctChange,
                        'is_visible' => $isVisible,
                        'updated_by_user_id' => $actorId,
                    ])->save();
                } else {
                    DailyPrice::query()->create([
                        'product_id' => $product->id,
                        'date' => $targetDate,
                        'yesterday_price' => $yesterdayPrice,
                        'today_price' => $todayPrice,
                        'percentage_change' => $pctChange,
                        'is_visible' => $isVisible,
                        'updated_by_user_id' => $actorId,
                    ]);
                }

                $product->forceFill([
                    'yesterday_price_per_kg' => $yesterdayPrice,
                    'base_price_per_kg' => $todayPrice,
                ])->save();

                // Recalculate standard weight options while preserving custom overrides.
                ProductWeightOption::query()
                    ->where('product_id', $product->id)
                    ->where('is_custom_price', false)
                    ->get()
                    ->each(function (ProductWeightOption $option) use ($todayPrice): void {
                        $option->forceFill([
                            'price' => round($todayPrice * ((float) $option->weight_in_kg), 2),
                        ])->save();
                    });

                $updated++;
            }

            Setting::setValue('prices_last_updated_at', now()->toDateTimeString(), 'general', 'string');

            return $updated;
        });
    }
}
