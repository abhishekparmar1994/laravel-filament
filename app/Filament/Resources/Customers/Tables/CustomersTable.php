<?php

declare(strict_types=1);

namespace App\Filament\Resources\Customers\Tables;

use App\Models\Customer;
use App\Services\Auth\RefreshTokenService;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CustomersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('mobile')->searchable(),
                TextColumn::make('area.name')->label('Area')->placeholder('-'),
                TextColumn::make('orders_count')->label('Orders')->counts('orders')->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'active' ? 'success' : 'danger')
                    ->sortable(),
                TextColumn::make('created_at')->since()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'active' => 'Active',
                    'blocked' => 'Blocked',
                ]),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('toggleBlock')
                    ->label(fn (Customer $record): string => $record->isBlocked() ? 'Unblock' : 'Block')
                    ->icon(Heroicon::OutlinedNoSymbol)
                    ->color(fn (Customer $record): string => $record->isBlocked() ? 'success' : 'danger')
                    ->requiresConfirmation()
                    ->visible(fn (Customer $record): bool => auth()->user()?->can('update', $record) ?? false)
                    ->action(function (Customer $record): void {
                        $nextStatus = $record->isBlocked() ? 'active' : 'blocked';
                        $record->forceFill(['status' => $nextStatus])->save();

                        if ($nextStatus === 'blocked') {
                            app(RefreshTokenService::class)->revokeAllFor($record);
                        }

                        Notification::make()->title("Customer marked {$nextStatus}")->success()->send();
                    }),
            ]);
    }
}
