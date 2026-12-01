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
use Illuminate\Support\Collection;
use UnitEnum;

class ManageStock extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBox;

    protected static string|UnitEnum|null $navigationGroup = 'Catalogue';

    protected static ?string $navigationLabel = 'Stock & Mandi Entry';

    protected static ?int $navigationSort = 4;

    protected static ?string $title = 'Stock & Daily Mandi Inventory';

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

    /**
     * @return Collection<int, StockMovement>
     */
    public function getRecentMovements(): Collection
    {
        return StockMovement::query()
            ->with(['product', 'user'])
            ->latest('id')
            ->limit(25)
            ->get();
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

        Notification::make()
            ->title("Stock updated for {$product->name_en}")
            ->success()
            ->send();
    }
}
