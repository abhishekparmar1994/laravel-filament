<?php

namespace App\Filament\Resources\ActivityLogs\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ActivityLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('event')
                    ->label(__('Event'))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'created' => 'success',
                        'updated' => 'info',
                        'deleted' => 'danger',
                        'restored', 'impersonated' => 'warning',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('description')
                    ->label(__('Description'))
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label(__('User'))
                    ->placeholder(__('System'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('subject_type')
                    ->label(__('Resource'))
                    ->formatStateUsing(fn (?string $state): string => $state ? class_basename($state) : '-')
                    ->sortable(),
                TextColumn::make('ip_address')
                    ->label(__('IP'))
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label(__('When'))
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('event')
                    ->label(__('Event'))
                    ->options([
                        'created' => __('Created'),
                        'updated' => __('Updated'),
                        'deleted' => __('Deleted'),
                        'restored' => __('Restored'),
                        'impersonated' => __('Impersonated'),
                        'stopped_impersonation' => __('Stopped Impersonation'),
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
