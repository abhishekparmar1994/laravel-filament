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
                    ->label('Image')
                    ->disk('public')
                    ->square(),
                TextColumn::make('name_en')
                    ->label('Product')
                    ->description(fn (Product $record): ?string => $record->name_local)
                    ->searchable(['name_en', 'name_local', 'sku'])
                    ->sortable(),
                TextColumn::make('category.name')
                    ->badge()
                    ->sortable(),
                TextColumn::make('weightOptions.weight_label')
                    ->label('Pack Options')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('base_price_per_kg')
                    ->label('Price / kg')
                    ->money('INR')
                    ->sortable(),
                TextColumn::make('current_stock')
                    ->label('Stock (kg)')
                    ->badge()
                    ->color(fn (Product $record): string => match (true) {
                        (float) $record->current_stock <= 0 => 'danger',
                        $record->isLowStock() => 'warning',
                        default => 'success',
                    })
                    ->sortable(),
                IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean()
                    ->toggleable(),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->since()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->relationship('category', 'name')
                    ->preload(),
                TernaryFilter::make('is_active')
                    ->label('Active Status'),
                TernaryFilter::make('is_featured')
                    ->label('Featured'),
                Filter::make('low_stock')
                    ->label('Low / Out of Stock')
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
                        ->label('Set Active')
                        ->icon(Heroicon::OutlinedEye)
                        ->visible(fn (): bool => auth()->user()?->hasPermission('products.update') ?? false)
                        ->action(function (Collection $records): void {
                            $records->each(fn (Product $product) => $product->forceFill(['is_active' => true])->save());
                            Notification::make()->title("Activated {$records->count()} product(s)")->success()->send();
                        }),
                    BulkAction::make('bulkDeactivate')
                        ->label('Deactivate')
                        ->icon(Heroicon::OutlinedEyeSlash)
                        ->color('warning')
                        ->visible(fn (): bool => auth()->user()?->hasPermission('products.update') ?? false)
                        ->action(function (Collection $records): void {
                            $records->each(fn (Product $product) => $product->forceFill(['is_active' => false])->save());
                            Notification::make()->title("Deactivated {$records->count()} product(s)")->success()->send();
                        }),
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
