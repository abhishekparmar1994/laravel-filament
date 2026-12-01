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
                    ->label('Order #')
                    ->description(fn (Order $record): string => "{$record->items_count} item(s) • {$record->delivery_slot}")
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer.name')
                    ->label('Customer')
                    ->description(fn (Order $record): ?string => $record->customer?->mobile)
                    ->searchable(['customers.name', 'customers.mobile']),
                TextColumn::make('delivery_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('deliveryBoy.name')
                    ->label('Driver')
                    ->placeholder('Unassigned')
                    ->sortable(),
                TextColumn::make('status')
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
                    ->label('Method')
                    ->badge(),
                TextColumn::make('payment_status')
                    ->label('Payment')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'failed' => 'danger',
                        default => 'warning',
                    }),
                IconColumn::make('cod_collected')
                    ->label('COD')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('grand_total')
                    ->label('Total')
                    ->money('INR')
                    ->sortable(),
            ])
            ->filters([
                Filter::make('delivery_date')
                    ->form([
                        DatePicker::make('date')->label('Delivery Date'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query->when(
                        $data['date'] ?? null,
                        fn (Builder $q, string $date): Builder => $q->whereDate('delivery_date', $date),
                    )),
                SelectFilter::make('delivery_boy_id')
                    ->label('Delivery Boy')
                    ->relationship('deliveryBoy', 'name')
                    ->preload(),
                Filter::make('unassigned')
                    ->label('Unassigned Orders Only')
                    ->query(fn (Builder $query): Builder => $query
                        ->whereNull('delivery_boy_id')
                        ->where('fulfillment_type', 'delivery')
                        ->whereNotIn('status', [Order::STATUS_DELIVERED, Order::STATUS_CANCELLED])),
                SelectFilter::make('payment_method')
                    ->options([
                        'cod' => 'COD',
                        'upi' => 'UPI',
                        'online' => 'Online (Razorpay)',
                    ]),
                SelectFilter::make('payment_status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'failed' => 'Failed',
                        'refunded' => 'Refunded',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('printInvoice')
                    ->label('Invoice')
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->color('gray')
                    ->visible(fn (Order $record): bool => auth()->user()?->hasPermission('orders.print') || (auth()->user()?->can('view', $record) ?? false))
                    ->url(fn (Order $record): string => route('admin.orders.invoice', ['order' => $record]), shouldOpenInNewTab: true),
                Action::make('printPackingSlip')
                    ->label('Slip')
                    ->icon(Heroicon::OutlinedTag)
                    ->color('gray')
                    ->visible(fn (Order $record): bool => auth()->user()?->hasPermission('orders.print') || (auth()->user()?->can('view', $record) ?? false))
                    ->url(fn (Order $record): string => route('admin.orders.packing-slip', ['order' => $record]), shouldOpenInNewTab: true),
                Action::make('confirm')
                    ->label('Confirm')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('info')
                    ->visible(fn (Order $record): bool => $record->status === Order::STATUS_PENDING && (auth()->user()?->can('update', $record) ?? false))
                    ->action(function (Order $record): void {
                        app(OrderWorkflowService::class)->transitionStatus($record, Order::STATUS_CONFIRMED);
                        Notification::make()->title("Confirmed {$record->order_number}")->success()->send();
                    }),
                Action::make('preparing')
                    ->label('Mark Preparing')
                    ->icon(Heroicon::OutlinedCube)
                    ->color('warning')
                    ->visible(fn (Order $record): bool => $record->status === Order::STATUS_CONFIRMED && (auth()->user()?->can('update', $record) ?? false))
                    ->action(function (Order $record): void {
                        app(OrderWorkflowService::class)->transitionStatus($record, Order::STATUS_PREPARING);
                        Notification::make()->title("Marked {$record->order_number} preparing")->success()->send();
                    }),
                Action::make('assignDriver')
                    ->label('Assign Driver')
                    ->icon(Heroicon::OutlinedTruck)
                    ->visible(fn (Order $record): bool => ! in_array($record->status, [Order::STATUS_DELIVERED, Order::STATUS_CANCELLED], true) && (auth()->user()?->can('update', $record) ?? false))
                    ->schema([
                        Select::make('delivery_boy_id')
                            ->label('Delivery Boy')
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
                    ->label('Cancel')
                    ->icon(Heroicon::OutlinedXCircle)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (Order $record): bool => ! in_array($record->status, [Order::STATUS_DELIVERED, Order::STATUS_CANCELLED], true) && (auth()->user()?->can('cancel', $record) ?? false))
                    ->schema([
                        TextInput::make('reason')->required()->maxLength(255),
                    ])
                    ->action(function (Order $record, array $data): void {
                        app(OrderWorkflowService::class)->cancelOrder($record, (string) $data['reason']);
                        Notification::make()->title("Cancelled {$record->order_number}")->success()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulkMarkPreparing')
                        ->label('Mark as Preparing')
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

                            Notification::make()->title("Marked {$count} order(s) as preparing")->success()->send();
                        }),
                    BulkAction::make('bulkAssignDriver')
                        ->label('Assign Delivery Boy')
                        ->icon(Heroicon::OutlinedTruck)
                        ->visible(fn (): bool => auth()->user()?->hasPermission('orders.update') ?? false)
                        ->schema([
                            Select::make('delivery_boy_id')
                                ->label('Delivery Boy')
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

                            Notification::make()->title("Assigned {$driver->name} to {$count} order(s)")->success()->send();
                        }),
                ]),
            ]);
    }
}
