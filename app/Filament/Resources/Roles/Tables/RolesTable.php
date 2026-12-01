<?php

namespace App\Filament\Resources\Roles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RolesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('Name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->label(__('Slug'))
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('permissions.name')
                    ->label(__('Permissions'))
                    ->badge()
                    ->limitList(3)
                    ->expandableLimitedList()
                    ->placeholder(__('None'))
                    ->searchable(),
                TextColumn::make('users.name')
                    ->label(__('Users'))
                    ->badge()
                    ->limitList(3)
                    ->expandableLimitedList()
                    ->placeholder(__('None'))
                    ->searchable(),
                TextColumn::make('permissions_count')
                    ->label(__('Permission Count'))
                    ->counts('permissions')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('users_count')
                    ->label(__('User Count'))
                    ->counts('users')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label(__('Created At'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
