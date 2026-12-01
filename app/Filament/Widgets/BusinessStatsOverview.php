<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Filament\Pages\ManageCashSettlements;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\CashSettlement;
use App\Models\Order;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BusinessStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 0;

    protected static ?bool $isLazyLoaded = false;

    public static function canView(): bool
    {
        return auth()->user()?->hasPermission('orders.view_any') ?? false;
    }

    /**
     * @return array<int, Stat>
     */
    protected function getStats(): array
    {
        $today = now()->toDateString();

        $todayOrders = Order::query()
            ->whereDate('delivery_date', $today)
            ->where('status', '!=', Order::STATUS_CANCELLED);

        $todayCount = (clone $todayOrders)->count();
        $todayRevenue = (float) (clone $todayOrders)->sum('grand_total');
        $unassignedCount = Order::query()
            ->whereNull('delivery_boy_id')
            ->whereNotIn('status', [Order::STATUS_DELIVERED, Order::STATUS_CANCELLED])
            ->count();
        $pendingCod = (float) CashSettlement::query()
            ->where('status', '!=', 'verified')
            ->sum('cod_collected_amount');

        $deliveredToday = Order::query()
            ->whereDate('delivery_date', $today)
            ->where('status', Order::STATUS_DELIVERED)
            ->count();

        return [
            Stat::make("Today's Orders", $todayCount)
                ->description("{$deliveredToday} delivered today")
                ->descriptionIcon(Heroicon::OutlinedShoppingCart)
                ->color('primary')
                ->url(OrderResource::canViewAny() ? OrderResource::getUrl() : null),
            Stat::make('Morning Revenue', '₹'.number_format($todayRevenue, 2))
                ->description('Scheduled & confirmed gross value')
                ->descriptionIcon(Heroicon::OutlinedCurrencyRupee)
                ->color('success')
                ->url(OrderResource::canViewAny() ? OrderResource::getUrl() : null),
            Stat::make('Unassigned Deliveries', $unassignedCount)
                ->description('Awaiting driver dispatch')
                ->descriptionIcon(Heroicon::OutlinedTruck)
                ->color($unassignedCount > 0 ? 'warning' : 'success')
                ->url(OrderResource::canViewAny() ? OrderResource::getUrl() : null),
            Stat::make('Pending COD Cash', '₹'.number_format($pendingCod, 2))
                ->description('Awaiting cashier verification')
                ->descriptionIcon(Heroicon::OutlinedBanknotes)
                ->color($pendingCod > 0 ? 'info' : 'success')
                ->url(ManageCashSettlements::canAccess() ? ManageCashSettlements::getUrl() : null),
        ];
    }
}
