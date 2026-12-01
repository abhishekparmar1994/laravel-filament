<?php

declare(strict_types=1);

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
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
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All'),
            'pending' => Tab::make('Pending')->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', Order::STATUS_PENDING)),
            'confirmed' => Tab::make('Confirmed')->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', Order::STATUS_CONFIRMED)),
            'preparing' => Tab::make('Preparing')->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', Order::STATUS_PREPARING)),
            'out_for_delivery' => Tab::make('Out for Delivery')->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', Order::STATUS_OUT_FOR_DELIVERY)),
            'delivered' => Tab::make('Delivered')->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', Order::STATUS_DELIVERED)),
            'cancelled' => Tab::make('Cancelled')->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', Order::STATUS_CANCELLED)),
        ];
    }

    /**
     * @return array<int, Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportProcurement')
                ->label('Procurement CSV')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->visible(fn (): bool => auth()->user()?->hasPermission('orders.print') ?? false)
                ->schema([
                    DatePicker::make('date')
                        ->label('Delivery Date')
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
