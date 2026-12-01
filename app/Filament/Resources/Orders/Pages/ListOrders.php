<?php

declare(strict_types=1);

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Orders\Widgets\OrdersStatsOverview;
use App\Models\Order;
use App\Models\OrderItem;
use App\Support\CsvSanitizer;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    /**
     * @return array<int, class-string>
     */
    protected function getHeaderWidgets(): array
    {
        return [
            OrdersStatsOverview::class,
        ];
    }

    /**
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        return [
            'all' => Tab::make(__('All'))
                ->badge(fn (): int => Order::query()->count()),
            'pending' => Tab::make(__('Pending'))
                ->badge(fn (): int => Order::query()->where('status', Order::STATUS_PENDING)->count())
                ->badgeColor('gray')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', Order::STATUS_PENDING)),
            'confirmed' => Tab::make(__('Confirmed'))
                ->badge(fn (): int => Order::query()->where('status', Order::STATUS_CONFIRMED)->count())
                ->badgeColor('info')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', Order::STATUS_CONFIRMED)),
            'preparing' => Tab::make(__('Preparing'))
                ->badge(fn (): int => Order::query()->where('status', Order::STATUS_PREPARING)->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', Order::STATUS_PREPARING)),
            'out_for_delivery' => Tab::make(__('Out for Delivery'))
                ->badge(fn (): int => Order::query()->where('status', Order::STATUS_OUT_FOR_DELIVERY)->count())
                ->badgeColor('primary')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', Order::STATUS_OUT_FOR_DELIVERY)),
            'delivered' => Tab::make(__('Delivered'))
                ->badge(fn (): int => Order::query()->where('status', Order::STATUS_DELIVERED)->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', Order::STATUS_DELIVERED)),
            'cancelled' => Tab::make(__('Cancelled'))
                ->badge(fn (): int => Order::query()->where('status', Order::STATUS_CANCELLED)->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', Order::STATUS_CANCELLED)),
        ];
    }

    /**
     * @return array<int, Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportProcurement')
                ->label(__('Procurement CSV'))
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->visible(fn (): bool => auth()->user()?->hasPermission('orders.print') ?? false)
                ->schema([
                    DatePicker::make('date')
                        ->label(__('Delivery Date'))
                        ->default(now()->toDateString())
                        ->required(),
                ])
                ->action(fn (array $data): StreamedResponse => static::exportProcurementCsv((string) $data['date'])),
        ];
    }

    /**
     * Export total kg and pack quantities required per vegetable for a scheduled delivery date.
     */
    public static function exportProcurementCsv(string $deliveryDate): StreamedResponse
    {
        $filename = "morning-procurement-{$deliveryDate}.csv";

        return response()->streamDownload(function () use ($deliveryDate): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            fputcsv($handle, ['Product', 'Pack Weight', 'Pack Count', 'Total Weight (kg)']);

            OrderItem::query()
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->whereDate('orders.delivery_date', $deliveryDate)
                ->whereNotIn('orders.status', [Order::STATUS_CANCELLED])
                ->selectRaw('order_items.product_name_snapshot as product_name, order_items.weight_label, SUM(order_items.quantity) as total_packs, SUM(order_items.weight_in_kg * order_items.quantity) as total_kg')
                ->groupBy('order_items.product_name_snapshot', 'order_items.weight_label')
                ->orderBy('order_items.product_name_snapshot')
                ->get()
                ->each(function (object $row) use ($handle): void {
                    fputcsv($handle, CsvSanitizer::row([
                        $row->product_name ?? 'Vegetable',
                        $row->weight_label,
                        $row->total_packs,
                        number_format((float) $row->total_kg, 3, '.', ''),
                    ]));
                });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
