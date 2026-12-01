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
                Section::make('Order Summary')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('order_number')->label('Order #')->badge(),
                        TextEntry::make('status')->badge(),
                        TextEntry::make('delivery_date')->date(),
                        TextEntry::make('delivery_slot'),
                        TextEntry::make('fulfillment_type')->badge(),
                        TextEntry::make('deliveryBoy.name')->label('Delivery Boy')->placeholder('Unassigned'),
                        TextEntry::make('subtotal')->money('INR'),
                        TextEntry::make('discount_amount')->money('INR'),
                        TextEntry::make('delivery_fee')->money('INR'),
                        TextEntry::make('grand_total')->label('Grand Total')->money('INR'),
                        TextEntry::make('payment_method')->badge(),
                        TextEntry::make('payment_status')->badge(),
                        IconEntry::make('cod_collected')->label('COD Collected')->boolean(),
                        TextEntry::make('coupon_code')->placeholder('None'),
                        TextEntry::make('cancellation_reason')->placeholder('-'),
                    ]),
                Section::make('Customer & Delivery Address')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('customer.name')->label('Customer'),
                        TextEntry::make('customer.mobile')->label('Mobile'),
                        TextEntry::make('deliveryArea.name')->label('Delivery Area')->placeholder('-'),
                        TextEntry::make('delivery_address_snapshot')
                            ->label('Address Snapshot')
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
                            ->label('Map Link')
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
                        TextEntry::make('customer_notes')->placeholder('-')->columnSpanFull(),
                        TextEntry::make('admin_notes')->placeholder('-')->columnSpanFull(),
                    ]),
                Section::make('Order Items')
                    ->columnSpanFull()
                    ->schema([
                        RepeatableEntry::make('items')
                            ->columns(4)
                            ->schema([
                                TextEntry::make('product_name_snapshot')->label('Product'),
                                TextEntry::make('weight_label')->label('Pack'),
                                TextEntry::make('quantity'),
                                TextEntry::make('line_total')->money('INR'),
                            ]),
                    ]),
                Section::make('Payments & Timeline')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        RepeatableEntry::make('payments')
                            ->columns(4)
                            ->columnSpanFull()
                            ->schema([
                                TextEntry::make('gateway')->badge(),
                                TextEntry::make('gateway_order_id')->placeholder('-'),
                                TextEntry::make('gateway_payment_id')->placeholder('-'),
                                TextEntry::make('status')->badge(),
                            ]),
                        TextEntry::make('timeline')
                            ->label('Status Timeline')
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
