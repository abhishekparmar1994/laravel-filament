<?php

declare(strict_types=1);

namespace App\Filament\Resources\DeliveryBoys\Tables;

use App\Models\DeliveryBoy;
use App\Services\Auth\RefreshTokenService;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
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
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('mobile')->searchable(),
                TextColumn::make('vehicle_number')->label('Vehicle')->placeholder('-'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'active' ? 'success' : 'gray')
                    ->sortable(),
                IconColumn::make('is_active')->label('Active')->boolean(),
                TextColumn::make('orders_count')->label('Orders')->counts('orders')->sortable(),
                TextColumn::make('last_login_at')->since()->placeholder('Never'),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'active' => 'Active',
                    'off_duty' => 'Off Duty',
                ]),
                TernaryFilter::make('is_active')->label('Account Status'),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('revokeSessions')
                    ->label('Revoke Sessions')
                    ->icon(Heroicon::OutlinedShieldExclamation)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (DeliveryBoy $record): bool => auth()->user()?->can('update', $record) ?? false)
                    ->action(function (DeliveryBoy $record): void {
                        app(RefreshTokenService::class)->revokeAllFor($record);
                        Notification::make()->title("Revoked app sessions for {$record->name}")->success()->send();
                    }),
            ]);
    }
}
