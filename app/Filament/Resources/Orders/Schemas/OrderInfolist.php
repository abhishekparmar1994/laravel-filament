<?php

declare(strict_types=1);

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make(__('Order Summary'))
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('order_number')->label(__('Order #'))->badge(),
                        TextEntry::make('status')->label(__('Status'))->badge(),
                        TextEntry::make('delivery_date')->label(__('Delivery Date'))->date(),
                        TextEntry::make('delivery_slot')->label(__('Delivery Slot')),
                        TextEntry::make('fulfillment_type')->label(__('Fulfillment'))->badge(),
                        TextEntry::make('deliveryBoy.name')->label(__('Delivery Boy'))->placeholder(__('Unassigned')),
                        TextEntry::make('subtotal')->label(__('Subtotal'))->money('INR'),
                        TextEntry::make('discount_amount')->label(__('Discount'))->money('INR'),
                        TextEntry::make('delivery_fee')->label(__('Delivery Fee'))->money('INR'),
                        TextEntry::make('grand_total')->label(__('Grand Total'))->money('INR'),
                        TextEntry::make('payment_method')->label(__('Payment Method'))->badge(),
                        TextEntry::make('payment_status')->label(__('Payment Status'))->badge(),
                        IconEntry::make('cod_collected')->label(__('COD Collected'))->boolean(),
                        TextEntry::make('cancellation_reason')->label(__('Cancellation Reason'))->placeholder('-'),
                    ]),
                Section::make(__('Customer & Delivery Address'))
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('customer.name')->label(__('Customer')),
                        TextEntry::make('customer.mobile')->label(__('Mobile')),
                        TextEntry::make('delivery_address_snapshot')
                            ->label(__('Address Snapshot'))
                            ->formatStateUsing(function (mixed $state): string {
                                if (! is_array($state)) {
                                    return '-';
                                }

                                return collect([
                                    $state['recipient_name'] ?? null,
                                    $state['address_line'] ?? null,
                                    $state['landmark'] ?? null,
                                    $state['pincode'] ?? null,
                                ])->filter()->implode(', ');
                            }),
                        TextEntry::make('id')
                            ->label(__('Map Link'))
                            ->formatStateUsing(function (Order $record): string {
                                $snap = $record->delivery_address_snapshot ?? [];

                                if (! empty($snap['latitude']) && ! empty($snap['longitude'])) {
                                    return "https://www.google.com/maps/search/?api=1&query={$snap['latitude']},{$snap['longitude']}";
                                }

                                $query = urlencode(implode(' ', array_filter([
                                    $snap['address_line'] ?? '',
                                    $snap['pincode'] ?? '',
                                ])));

                                return $query !== '' ? "https://www.google.com/maps/search/?api=1&query={$query}" : '-';
                            })
                            ->url(fn (Order $record): ?string => self::resolveMapUrl($record), shouldOpenInNewTab: true)
                            ->columnSpanFull(),
                        TextEntry::make('customer_notes')->label(__('Customer Notes'))->placeholder('-')->columnSpanFull(),
                        TextEntry::make('admin_notes')->label(__('Admin Notes'))->placeholder('-')->columnSpanFull(),
                    ]),
                Section::make(__('Order Items'))
                    ->columnSpanFull()
                    ->schema([
                        RepeatableEntry::make('items')
                            ->label(__('Items'))
                            ->columns(4)
                            ->schema([
                                TextEntry::make('product_name_snapshot')->label(__('Product')),
                                TextEntry::make('weight_label')->label(__('Pack')),
                                TextEntry::make('quantity')->label(__('Quantity')),
                                TextEntry::make('line_total')->label(__('Total'))->money('INR'),
                            ]),
                    ]),
                Section::make(__('Payments & Timeline'))
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        RepeatableEntry::make('payments')
                            ->label(__('Payments'))
                            ->columns(4)
                            ->columnSpanFull()
                            ->schema([
                                TextEntry::make('gateway')->label(__('Gateway'))->badge(),
                                TextEntry::make('gateway_order_id')->label(__('Gateway Order ID'))->placeholder('-'),
                                TextEntry::make('gateway_payment_id')->label(__('Gateway Payment ID'))->placeholder('-'),
                                TextEntry::make('status')->label(__('Status'))->badge(),
                            ]),
                        TextEntry::make('timeline')
                            ->label(__('Status Timeline'))
                            ->formatStateUsing(fn (mixed $state): string => $state ? (string) json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : '-')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    private static function resolveMapUrl(Order $record): ?string
    {
        $snap = $record->delivery_address_snapshot ?? [];

        if (! empty($snap['latitude']) && ! empty($snap['longitude'])) {
            return "https://www.google.com/maps/search/?api=1&query={$snap['latitude']},{$snap['longitude']}";
        }

        $query = urlencode(implode(' ', array_filter([
            $snap['address_line'] ?? '',
            $snap['pincode'] ?? '',
        ])));

        return $query !== '' ? "https://www.google.com/maps/search/?api=1&query={$query}" : null;
    }
}
