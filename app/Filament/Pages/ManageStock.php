<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Models\Product;
use App\Models\StockMovement;
use App\Services\InventoryService;
use BackedEnum;
use DomainException;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Collection;
use UnitEnum;

class ManageStock extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBox;

    protected static string|UnitEnum|null $navigationGroup = 'Catalogue';

    protected static ?string $navigationLabel = 'Stock & Mandi Entry';

    protected static ?int $navigationSort = 4;

    protected static ?string $title = 'Stock & Daily Mandi Inventory';

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return __('Catalogue');
    }

    public static function getNavigationLabel(): string
    {
        return __('Stock & Mandi Entry');
    }

    public function getTitle(): string
    {
        return __('Stock & Daily Mandi Inventory');
    }

    protected string $view = 'filament.pages.manage-stock';

    public string $productId = '';

    public string $reason = 'purchase';

    public string $quantityKg = '';

    public string $supplierCost = '';

    public string $note = '';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return ($user?->hasPermission('stock.view') ?? false) || ($user?->hasPermission('stock.update') ?? false);
    }

    /**
     * @return Collection<int, Product>
     */
    public function getProducts(): Collection
    {
        return Product::query()->orderBy('name_en')->get();
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading(__('Recent Stock Ledger'))
            ->query(StockMovement::query()->with(['product', 'user']))
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label(__('When'))
                    ->since()
                    ->tooltip(fn (StockMovement $record): ?string => $record->created_at?->toDateTimeString())
                    ->sortable(),
                TextColumn::make('product.name_en')
                    ->label(__('Product'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('reason')
                    ->label(__('Reason'))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'purchase' => 'success',
                        'order' => 'info',
                        'wastage' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('change_kg')
                    ->label(__('Delta (kg)'))
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('balance_after')
                    ->label(__('Balance (kg)'))
                    ->numeric(decimalPlaces: 2)
                    ->placeholder('-')
                    ->sortable(),
                TextColumn::make('supplier_cost')
                    ->label(__('Cost (₹)'))
                    ->money('INR')
                    ->placeholder('-'),
                TextColumn::make('note')
                    ->label(__('Note'))
                    ->placeholder('-')
                    ->limit(60)
                    ->wrap(),
            ])
            ->filters([
                SelectFilter::make('reason')
                    ->label(__('Reason'))
                    ->options([
                        'purchase' => __('Purchase'),
                        'order' => __('Order'),
                        'wastage' => __('Wastage'),
                        'manual_correction' => __('Manual Correction'),
                        'close_day' => __('Close Day'),
                    ]),
            ])
            ->emptyStateHeading(__('No stock movements recorded yet.'));
    }

    public function submitAdjustment(InventoryService $inventory): void
    {
        if (! (auth()->user()?->hasPermission('stock.update') ?? false)) {
            abort(403);
        }

        if ($this->productId === '' || ! is_numeric($this->quantityKg) || (float) $this->quantityKg === 0.0) {
            Notification::make()->title('Select a product and enter a non-zero quantity (kg).')->danger()->send();

            return;
        }

        $product = Product::query()->findOrFail((int) $this->productId);
        $delta = (float) $this->quantityKg;

        if (in_array($this->reason, ['wastage', 'close_day'], true) && $delta > 0) {
            $delta = -$delta;
        }

        try {
            $inventory->adjustStock(
                product: $product,
                deltaKg: $delta,
                reason: $this->reason,
                note: $this->note !== '' ? $this->note : null,
                supplierCost: $this->supplierCost !== '' ? (float) $this->supplierCost : null,
                userId: auth('web')->id(),
            );
        } catch (DomainException $e) {
            Notification::make()->title($e->getMessage())->danger()->send();

            return;
        }

        $this->quantityKg = '';
        $this->supplierCost = '';
        $this->note = '';
        $this->resetTable();

        Notification::make()
            ->title("Stock updated for {$product->name_en}")
            ->success()
            ->send();
    }
}
