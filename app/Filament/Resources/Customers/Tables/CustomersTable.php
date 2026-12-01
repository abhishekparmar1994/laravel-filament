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
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CustomersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('name')->label(__('Name'))->searchable()->sortable(),
                TextColumn::make('mobile')->label(__('Mobile'))->searchable(),
                TextColumn::make('orders_count')->label(__('Orders'))->counts('orders')->badge()->color('info')->sortable(),
                TextColumn::make('orders_sum_grand_total')->label(__('Lifetime Spend'))->sum('orders', 'grand_total')->money('INR')->placeholder('₹0.00')->sortable(),
                TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->color(fn (string $state): string => $state === 'active' ? 'success' : 'danger')
                    ->sortable(),
                TextColumn::make('created_at')->label(__('Joined'))->since()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label(__('Status'))
                    ->options([
                        'active' => __('Active'),
                        'blocked' => __('Blocked'),
                    ]),
                Filter::make('repeat_buyers')
                    ->label(__('Repeat Buyers (2+ Orders)'))
                    ->query(fn (Builder $query): Builder => $query->has('orders', '>=', 2)),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('toggleBlock')
                    ->label(fn (Customer $record): string => $record->isBlocked() ? __('Unblock') : __('Block'))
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
