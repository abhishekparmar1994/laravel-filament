<?php

declare(strict_types=1);

namespace App\Filament\Resources\Orders\Widgets;

use App\Models\DeliveryBoy;
use App\Models\Order;
use App\Models\OrderItem;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrdersStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $today = now()->toDateString();

        $todayOrders = Order::query()->whereDate('delivery_date', $today);
        $revenueToday = (float) (clone $todayOrders)->where('status', '!=', Order::STATUS_CANCELLED)->sum('grand_total');
        $todayCount = (clone $todayOrders)->count();

        $unassigned = Order::query()
            ->whereNull('delivery_boy_id')
            ->where('fulfillment_type', 'delivery')
            ->whereNotIn('status', [Order::STATUS_DELIVERED, Order::STATUS_CANCELLED])
            ->count();

        $loadedWeightKg = (float) OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereDate('orders.delivery_date', $today)
            ->whereNotIn('orders.status', [Order::STATUS_CANCELLED])
            ->selectRaw('COALESCE(SUM(order_items.weight_in_kg * order_items.quantity), 0) as total_kg')
            ->value('total_kg');

        $activeRiders = DeliveryBoy::query()->where('is_active', true)->where('status', 'active')->count();
        $totalRiders = DeliveryBoy::query()->where('is_active', true)->count();

        return [
            Stat::make(__('Slot Revenue (Today)'), '₹'.number_format($revenueToday, 2))
                ->description(__(':count orders scheduled today', ['count' => $todayCount]))
                ->color('success'),
            Stat::make(__('Unassigned Orders'), (string) $unassigned)
                ->description($unassigned > 0 ? __('Needs rider allocation') : __('All delivery orders assigned'))
                ->color($unassigned > 0 ? 'warning' : 'success'),
            Stat::make(__('Total Crate Weight'), number_format($loadedWeightKg, 1).' kg')
                ->description(__("Across today's active orders"))
                ->color('info'),
            Stat::make(__('Active Riders'), "{$activeRiders} / {$totalRiders}")
                ->description(__('Available on morning routes'))
                ->color('primary'),
        ];
    }
}
