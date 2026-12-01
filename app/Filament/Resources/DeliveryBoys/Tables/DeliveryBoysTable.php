<?php

declare(strict_types=1);

namespace App\Filament\Resources\DeliveryBoys\Tables;

use App\Models\DeliveryBoy;
use App\Services\Auth\RefreshTokenService;
use App\Support\RoleHierarchy;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class DeliveryBoysTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo_url')
                    ->label('')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('name')
                    ->label(__('Name'))
                    ->description(fn (DeliveryBoy $record): string => $record->mobile)
                    ->searchable(['name', 'mobile'])
                    ->sortable(),
                TextColumn::make('vehicle_number')->label(__('Vehicle'))->placeholder('-'),
                TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->color(fn (string $state): string => $state === 'active' ? 'success' : 'gray')
                    ->sortable(),
                IconColumn::make('is_active')->label(__('Active'))->boolean(),
                TextColumn::make('orders_count')->label(__('Orders'))->counts('orders')->badge()->color('info')->sortable(),
                TextColumn::make('pending_cod')
                    ->label(__('Pending COD'))
                    ->state(fn (DeliveryBoy $record): float => (float) $record->cashSettlements()
                        ->where('status', '!=', 'verified')
                        ->selectRaw('COALESCE(SUM(cod_collected_amount - submitted_amount), 0) as balance')
                        ->value('balance'))
                    ->money('INR'),
                TextColumn::make('last_login_at')->label(__('Last Login'))->since()->placeholder(__('Never')),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label(__('Status'))
                    ->options([
                        'active' => __('Active'),
                        'off_duty' => __('Off Duty'),
                    ]),
                TernaryFilter::make('is_active')->label(__('Account Status')),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('revokeSessions')
                    ->label(__('Revoke Sessions'))
                    ->icon(Heroicon::OutlinedShieldExclamation)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (): bool => auth()->user()?->hasRole(RoleHierarchy::ROLE_SUPER_ADMIN) ?? false)
                    ->action(function (DeliveryBoy $record): void {
                        abort_unless(auth()->user()?->hasRole(RoleHierarchy::ROLE_SUPER_ADMIN) ?? false, 403);

                        app(RefreshTokenService::class)->revokeAllFor($record);
                        Notification::make()->title("Revoked app sessions for {$record->name}")->success()->send();
                    }),
            ]);
    }
}
