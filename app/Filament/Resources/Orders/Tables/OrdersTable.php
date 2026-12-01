<?php

declare(strict_types=1);

namespace App\Filament\Resources\Orders\Tables;

use App\Models\DeliveryBoy;
use App\Models\Order;
use App\Services\OrderWorkflowService;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->withCount('items'))
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('order_number')
                    ->label(__('Order #'))
                    ->description(fn (Order $record): string => "{$record->items_count} • {$record->delivery_slot}")
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer.name')
                    ->label(__('Customer'))
                    ->description(fn (Order $record): ?string => $record->customer?->mobile)
                    ->searchable(['customers.name', 'customers.mobile']),
                TextColumn::make('delivery_date')
                    ->label(__('Delivery Date'))
                    ->date()
                    ->sortable(),
                TextColumn::make('deliveryBoy.name')
                    ->label(__('Driver'))
                    ->placeholder(__('Unassigned'))
                    ->sortable(),
                TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        Order::STATUS_PENDING => 'gray',
                        Order::STATUS_CONFIRMED => 'info',
                        Order::STATUS_PREPARING => 'warning',
                        Order::STATUS_OUT_FOR_DELIVERY => 'primary',
                        Order::STATUS_DELIVERED => 'success',
                        Order::STATUS_CANCELLED => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('payment_method')
                    ->label(__('Method'))
                    ->badge(),
                TextColumn::make('payment_status')
                    ->label(__('Payment'))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'failed' => 'danger',
                        default => 'warning',
                    }),
                IconColumn::make('cod_collected')
                    ->label(__('COD'))
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('grand_total')
                    ->label(__('Total'))
                    ->money('INR')
                    ->sortable(),
            ])
            ->filters([
                Filter::make('delivery_date')
                    ->form([
                        DatePicker::make('date')->label(__('Delivery Date')),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query->when(
                        $data['date'] ?? null,
                        fn (Builder $q, string $date): Builder => $q->whereDate('delivery_date', $date),
                    )),
                SelectFilter::make('delivery_boy_id')
                    ->label(__('Delivery Boy'))
                    ->relationship('deliveryBoy', 'name')
                    ->preload(),
                Filter::make('unassigned')
                    ->label(__('Unassigned Orders Only'))
                    ->query(fn (Builder $query): Builder => $query
                        ->whereNull('delivery_boy_id')
                        ->where('fulfillment_type', 'delivery')
                        ->whereNotIn('status', [Order::STATUS_DELIVERED, Order::STATUS_CANCELLED])),
                SelectFilter::make('payment_method')
                    ->label(__('Payment Method'))
                    ->options([
                        'cod' => 'COD',
                        'upi' => 'UPI',
                        'online' => __('Online (Razorpay)'),
                    ]),
                SelectFilter::make('payment_status')
                    ->label(__('Payment Status'))
                    ->options([
                        'pending' => __('Pending'),
                        'paid' => __('Paid'),
                        'failed' => __('Failed'),
                        'refunded' => __('Refunded'),
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('printInvoice')
                    ->label(__('Invoice'))
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->color('gray')
                    ->visible(fn (Order $record): bool => auth()->user()?->hasPermission('orders.print') || (auth()->user()?->can('view', $record) ?? false))
                    ->url(fn (Order $record): string => route('admin.orders.invoice', ['order' => $record]), shouldOpenInNewTab: true),
                // Disabled for now per user request: Print Packing Slip row action.
                // Action::make('printPackingSlip')
                //     ->label(__('Slip'))
                //     ->icon(Heroicon::OutlinedTag)
                //     ->color('gray')
                //     ->visible(fn (Order $record): bool => auth()->user()?->hasPermission('orders.print') || (auth()->user()?->can('view', $record) ?? false))
                //     ->url(fn (Order $record): string => route('admin.orders.packing-slip', ['order' => $record]), shouldOpenInNewTab: true),
                Action::make('confirm')
                    ->label(__('Confirm'))
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('info')
                    ->visible(fn (Order $record): bool => $record->status === Order::STATUS_PENDING && (auth()->user()?->can('update', $record) ?? false))
                    ->action(function (Order $record): void {
                        app(OrderWorkflowService::class)->transitionStatus($record, Order::STATUS_CONFIRMED);
                        Notification::make()->title("Confirmed {$record->order_number}")->success()->send();
                    }),
                Action::make('preparing')
                    ->label(__('Mark Preparing'))
                    ->icon(Heroicon::OutlinedCube)
                    ->color('warning')
                    ->visible(fn (Order $record): bool => $record->status === Order::STATUS_CONFIRMED && (auth()->user()?->can('update', $record) ?? false))
                    ->action(function (Order $record): void {
                        app(OrderWorkflowService::class)->transitionStatus($record, Order::STATUS_PREPARING);
                        Notification::make()->title("Marked {$record->order_number} preparing")->success()->send();
                    }),
                Action::make('assignDriver')
                    ->label(__('Assign Driver'))
                    ->icon(Heroicon::OutlinedTruck)
                    ->visible(fn (Order $record): bool => ! in_array($record->status, [Order::STATUS_DELIVERED, Order::STATUS_CANCELLED], true) && (auth()->user()?->can('update', $record) ?? false))
                    ->schema([
                        Select::make('delivery_boy_id')
                            ->label(__('Delivery Boy'))
                            ->options(fn (): array => DeliveryBoy::query()->where('is_active', true)->pluck('name', 'id')->all())
                            ->default(fn (Order $record): ?int => $record->delivery_boy_id)
                            ->searchable()
                            ->required(),
                    ])
                    ->action(function (Order $record, array $data): void {
                        $driver = DeliveryBoy::query()->findOrFail((int) $data['delivery_boy_id']);
                        app(OrderWorkflowService::class)->assignDeliveryBoy($record, $driver);
                        Notification::make()->title("Assigned {$driver->name} to {$record->order_number}")->success()->send();
                    }),
                Action::make('cancelOrder')
                    ->label(__('Cancel'))
                    ->icon(Heroicon::OutlinedXCircle)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (Order $record): bool => ! in_array($record->status, [Order::STATUS_DELIVERED, Order::STATUS_CANCELLED], true) && (auth()->user()?->can('cancel', $record) ?? false))
                    ->schema([
                        TextInput::make('reason')->label(__('Reason'))->required()->maxLength(255),
                    ])
                    ->action(function (Order $record, array $data): void {
                        app(OrderWorkflowService::class)->cancelOrder($record, (string) $data['reason']);
                        Notification::make()->title(__('Cancelled :order', ['order' => $record->order_number]))->success()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulkMarkPreparing')
                        ->label(__('Mark as Preparing'))
                        ->icon(Heroicon::OutlinedCube)
                        ->color('warning')
                        ->visible(fn (): bool => auth()->user()?->hasPermission('orders.update') ?? false)
                        ->action(function (Collection $records): void {
                            $workflow = app(OrderWorkflowService::class);
                            $count = 0;

                            foreach ($records as $record) {
                                if ($record instanceof Order && $record->status === Order::STATUS_CONFIRMED) {
                                    $workflow->transitionStatus($record, Order::STATUS_PREPARING);
                                    $count++;
                                }
                            }

                            Notification::make()->title(__('Marked :count order(s) as preparing', ['count' => $count]))->success()->send();
                        }),
                    BulkAction::make('bulkAssignDriver')
                        ->label(__('Assign Delivery Boy'))
                        ->icon(Heroicon::OutlinedTruck)
                        ->visible(fn (): bool => auth()->user()?->hasPermission('orders.update') ?? false)
                        ->schema([
                            Select::make('delivery_boy_id')
                                ->label(__('Delivery Boy'))
                                ->options(fn (): array => DeliveryBoy::query()->where('is_active', true)->pluck('name', 'id')->all())
                                ->searchable()
                                ->required(),
                        ])
                        ->action(function (Collection $records, array $data): void {
                            $driver = DeliveryBoy::query()->findOrFail((int) $data['delivery_boy_id']);
                            $workflow = app(OrderWorkflowService::class);
                            $count = 0;

                            foreach ($records as $record) {
                                if ($record instanceof Order && ! in_array($record->status, [Order::STATUS_DELIVERED, Order::STATUS_CANCELLED], true)) {
                                    $workflow->assignDeliveryBoy($record, $driver);
                                    $count++;
                                }
                            }

                            Notification::make()->title(__('Assigned :driver to :count order(s)', ['driver' => $driver->name, 'count' => $count]))->success()->send();
                        }),
                ]),
            ]);
    }
}
