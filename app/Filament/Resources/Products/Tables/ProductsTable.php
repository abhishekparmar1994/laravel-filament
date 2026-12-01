<?php

declare(strict_types=1);

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image_url')
                    ->label(__('Image'))
                    ->disk('public')
                    ->square(),
                TextColumn::make('name_en')
                    ->label(__('Product'))
                    ->description(fn (Product $record): ?string => $record->name_local)
                    ->searchable(['name_en', 'name_local', 'sku'])
                    ->sortable(),
                TextColumn::make('category.name')
                    ->label(__('Category'))
                    ->badge()
                    ->sortable(),
                TextColumn::make('weightOptions.weight_label')
                    ->label(__('Pack Options'))
                    ->badge()
                    ->color('gray'),
                TextColumn::make('base_price_per_kg')
                    ->label(__('Price / kg'))
                    ->money('INR')
                    ->sortable(),
                TextColumn::make('current_stock')
                    ->label(__('Stock (kg)'))
                    ->badge()
                    ->color(fn (Product $record): string => match (true) {
                        (float) $record->current_stock <= 0 => 'danger',
                        $record->isLowStock() => 'warning',
                        default => 'success',
                    })
                    ->sortable(),
                IconColumn::make('is_featured')
                    ->label(__('Featured'))
                    ->boolean()
                    ->toggleable(),
                IconColumn::make('is_active')
                    ->label(__('Active'))
                    ->boolean()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label(__('Updated at'))
                    ->since()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label(__('Category'))
                    ->relationship('category', 'name')
                    ->preload(),
                TernaryFilter::make('is_active')
                    ->label(__('Active Status')),
                TernaryFilter::make('is_featured')
                    ->label(__('Featured')),
                Filter::make('low_stock')
                    ->label(__('Low / Out of Stock'))
                    ->query(fn (Builder $query): Builder => $query->whereColumn('current_stock', '<=', 'low_stock_threshold')),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
                RestoreAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulkActivate')
                        ->label(__('Set Active'))
                        ->icon(Heroicon::OutlinedEye)
                        ->visible(fn (): bool => auth()->user()?->hasPermission('products.update') ?? false)
                        ->action(function (Collection $records): void {
                            $records->each(fn (Product $product) => $product->forceFill(['is_active' => true])->save());
                            Notification::make()->title(__('Updated product visibility'))->success()->send();
                        }),
                    BulkAction::make('bulkDeactivate')
                        ->label(__('Deactivate'))
                        ->icon(Heroicon::OutlinedEyeSlash)
                        ->color('warning')
                        ->visible(fn (): bool => auth()->user()?->hasPermission('products.update') ?? false)
                        ->action(function (Collection $records): void {
                            $records->each(fn (Product $product) => $product->forceFill(['is_active' => false])->save());
                            Notification::make()->title(__('Updated product visibility'))->success()->send();
                        }),
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
