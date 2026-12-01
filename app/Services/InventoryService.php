<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use DomainException;
use Illuminate\Support\Facades\DB;

/**
 * Handles atomic kg-based inventory adjustments, order reservations, and cancellations.
 */
class InventoryService
{
    /**
     * Adjust product stock in kg and persist an immutable StockMovement ledger entry.
     */
    public function adjustStock(
        Product $product,
        float $deltaKg,
        string $reason = 'manual_correction',
        ?string $note = null,
        ?float $supplierCost = null,
        ?int $userId = null,
        ?int $orderId = null,
    ): StockMovement {
        return DB::transaction(function () use ($product, $deltaKg, $reason, $note, $supplierCost, $userId, $orderId): StockMovement {
            $locked = Product::query()->whereKey($product->getKey())->lockForUpdate()->firstOrFail();
            $nextStock = round(((float) $locked->current_stock) + $deltaKg, 2);

            if ($nextStock < 0 && ! $locked->allow_out_of_stock_order && $deltaKg < 0) {
                throw new DomainException("Insufficient stock for {$locked->name_en}. Available: {$locked->current_stock} kg.");
            }

            $locked->forceFill([
                'current_stock' => max(0, $nextStock),
            ])->save();

            return StockMovement::query()->create([
                'product_id' => $locked->id,
                'user_id' => $userId ?? auth('web')->id(),
                'order_id' => $orderId,
                'change_kg' => round($deltaKg, 2),
                'balance_after' => (float) $locked->current_stock,
                'reason' => $reason,
                'note' => $note,
                'supplier_cost' => $supplierCost,
            ]);
        });
    }

    /**
     * Atomically reserve/deduct stock for all items in a newly placed order.
     *
     * @param  array<int, array{product_id: int, weight_in_kg: float, quantity: int}>  $items
     */
    public function reserveForOrder(Order $order, array $items): void
    {
        if ($items === []) {
            return;
        }

        // Aggregate and sort by product_id to avoid cross-transaction deadlocks.
        $requiredByProduct = [];
        foreach ($items as $item) {
            $pid = (int) $item['product_id'];
            $kg = round(((float) $item['weight_in_kg']) * ((int) $item['quantity']), 3);
            $requiredByProduct[$pid] = ($requiredByProduct[$pid] ?? 0.0) + $kg;
        }
        ksort($requiredByProduct);

        DB::transaction(function () use ($order, $requiredByProduct): void {
            $products = Product::query()
                ->whereIn('id', array_keys($requiredByProduct))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($requiredByProduct as $productId => $requiredKg) {
                $product = $products->get($productId);

                if (! $product instanceof Product || ! $product->is_active) {
                    throw new DomainException('One or more selected products are currently unavailable.');
                }

                $available = (float) $product->current_stock;

                if ($available < $requiredKg && ! $product->allow_out_of_stock_order) {
                    throw new DomainException("Insufficient stock for {$product->name_en} (requested {$requiredKg} kg, available {$available} kg).");
                }

                $nextStock = round(max(0.0, $available - $requiredKg), 2);
                $product->forceFill(['current_stock' => $nextStock])->save();

                StockMovement::query()->create([
                    'product_id' => $product->id,
                    'order_id' => $order->id,
                    'change_kg' => round(-$requiredKg, 2),
                    'balance_after' => $nextStock,
                    'reason' => 'order',
                    'note' => "Reserved for order {$order->order_number}",
                ]);
            }
        });
    }

    /**
     * Idempotently restore previously reserved stock when an order is cancelled or expires.
     */
    public function releaseForOrder(Order $order, string $note = 'Order cancelled'): void
    {
        DB::transaction(function () use ($order, $note): void {
            $netByProduct = StockMovement::query()
                ->where('order_id', $order->id)
                ->where('reason', 'order')
                ->selectRaw('product_id, SUM(change_kg) as net_change')
                ->groupBy('product_id')
                ->get();

            foreach ($netByProduct as $row) {
                $netChange = (float) $row->net_change;

                // Only restore if the net movement for this order+product is still negative.
                if ($netChange >= 0) {
                    continue;
                }

                $restoreKg = round(abs($netChange), 2);
                $product = Product::query()->whereKey((int) $row->product_id)->lockForUpdate()->first();

                if (! $product instanceof Product) {
                    continue;
                }

                $nextStock = round(((float) $product->current_stock) + $restoreKg, 2);
                $product->forceFill(['current_stock' => $nextStock])->save();

                StockMovement::query()->create([
                    'product_id' => $product->id,
                    'user_id' => auth('web')->id(),
                    'order_id' => $order->id,
                    'change_kg' => $restoreKg,
                    'balance_after' => $nextStock,
                    'reason' => 'order',
                    'note' => "{$note} ({$order->order_number})",
                ]);
            }
        });
    }
}
