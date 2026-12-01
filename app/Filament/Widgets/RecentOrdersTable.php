<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentOrdersTable extends TableWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->hasPermission('orders.view_any') ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading(__('Recent Orders'))
            ->query(
                Order::query()
                    ->with(['customer', 'deliveryBoy'])
                    ->latest()
                    ->limit(8),
            )
            ->paginated(false)
            ->columns([
                TextColumn::make('order_number')
                    ->label(__('Order #'))
                    ->badge()
                    ->weight('bold'),
                TextColumn::make('customer.name')
                    ->label(__('Customer'))
                    ->description(fn (Order $record): string => (string) ($record->customer?->mobile ?? '')),
                TextColumn::make('delivery_slot')
                    ->label(__('Slot'))
                    ->badge()
                    ->color('gray'),
                TextColumn::make('deliveryBoy.name')
                    ->label(__('Delivery Boy'))
                    ->placeholder(__('Unassigned'))
                    ->badge()
                    ->color(fn (Order $record): string => $record->delivery_boy_id ? 'info' : 'warning'),
                TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => __(ucwords(str_replace('_', ' ', $state))))
                    ->color(fn (string $state): string => match ($state) {
                        Order::STATUS_CONFIRMED => 'info',
                        Order::STATUS_PREPARING => 'warning',
                        Order::STATUS_OUT_FOR_DELIVERY => 'primary',
                        Order::STATUS_DELIVERED => 'success',
                        Order::STATUS_CANCELLED => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('grand_total')
                    ->label(__('Total'))
                    ->money('INR'),
                TextColumn::make('created_at')
                    ->label(__('Placed'))
                    ->since(),
            ])
            ->headerActions([
                Action::make('viewAllOrders')
                    ->label(__('View All Orders'))
                    ->icon(Heroicon::OutlinedClipboardDocumentCheck)
                    ->url(fn (): string => OrderResource::getUrl())
                    ->visible(fn (): bool => OrderResource::canViewAny()),
            ])
            ->recordActions([
                Action::make('view')
                    ->label(__('View'))
                    ->icon(Heroicon::OutlinedEye)
                    ->url(fn (Order $record): string => OrderResource::getUrl('view', ['record' => $record]))
                    ->visible(fn (Order $record): bool => auth()->user()?->can('view', $record) ?? false),
            ]);
    }
}
