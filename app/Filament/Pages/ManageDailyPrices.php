<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Models\Category;
use App\Models\DailyPrice;
use App\Models\Product;
use App\Services\DailyPriceService;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;
use UnitEnum;

class ManageDailyPrices extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCurrencyRupee;

    protected static string|UnitEnum|null $navigationGroup = 'Catalogue';

    protected static ?string $navigationLabel = 'Daily Prices';

    protected static ?int $navigationSort = 3;

    protected static ?string $title = 'Daily Bulk Price Editor';

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return __('Catalogue');
    }

    public static function getNavigationLabel(): string
    {
        return __('Daily Prices');
    }

    public function getTitle(): string
    {
        return __('Daily Bulk Price Editor');
    }

    protected string $view = 'filament.pages.manage-daily-prices';

    public string $date = '';

    public string $search = '';

    public string $categoryId = '';

    /**
     * @var array<int, array{today_price: string, is_visible: bool}>
     */
    public array $prices = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->hasPermission('daily_prices.update') ?? false;
    }

    public function mount(): void
    {
        $this->date = now()->toDateString();
        $this->loadPrices();
    }

    public function loadPrices(): void
    {
        $existingDaily = DailyPrice::query()
            ->whereDate('date', $this->date)
            ->get()
            ->keyBy('product_id');

        $this->prices = Product::query()
            ->where('is_active', true)
            ->orderBy('name_en')
            ->get()
            ->mapWithKeys(function (Product $product) use ($existingDaily): array {
                $daily = $existingDaily->get($product->id);

                return [
                    $product->id => [
                        'today_price' => (string) ($daily?->today_price ?? $product->base_price_per_kg),
                        'is_visible' => (bool) ($daily?->is_visible ?? true),
                    ],
                ];
            })
            ->all();
    }

    /**
     * @return Collection<int, Category>
     */
    public function getCategories(): Collection
    {
        return Category::query()->where('is_active', true)->orderBy('sort_order')->get();
    }

    /**
     * @return Collection<int, Product>
     */
    public function getProducts(): Collection
    {
        return Product::query()
            ->with('category')
            ->where('is_active', true)
            ->when($this->categoryId !== '', fn ($query) => $query->where('category_id', (int) $this->categoryId))
            ->when($this->search !== '', function ($query): void {
                $term = '%'.$this->search.'%';
                $query->where(fn ($sub) => $sub->where('name_en', 'like', $term)->orWhere('name_local', 'like', $term));
            })
            ->orderBy('name_en')
            ->get();
    }

    public function savePrices(DailyPriceService $service): void
    {
        if (! static::canAccess()) {
            abort(403);
        }

        $rows = [];

        foreach ($this->prices as $productId => $entry) {
            $value = (float) ($entry['today_price'] ?? 0);

            if ($value < 0) {
                Notification::make()->title('Prices cannot be negative.')->danger()->send();

                return;
            }

            $rows[] = [
                'product_id' => (int) $productId,
                'today_price' => $value,
                'is_visible' => (bool) ($entry['is_visible'] ?? true),
            ];
        }

        $count = $service->updateBulkPrices($rows, $this->date, auth('web')->id());

        Notification::make()
            ->title("Updated daily prices for {$count} product(s)")
            ->success()
            ->send();
    }

    public function copyYesterdayRates(): void
    {
        if (! static::canAccess()) {
            abort(403);
        }

        $products = Product::query()->where('is_active', true)->get();

        foreach ($products as $product) {
            if ((float) $product->yesterday_price_per_kg > 0) {
                $this->prices[$product->id] = [
                    'today_price' => (string) $product->yesterday_price_per_kg,
                    'is_visible' => (bool) ($this->prices[$product->id]['is_visible'] ?? true),
                ];
            }
        }

        Notification::make()
            ->title("Loaded yesterday's reference rates (click Save to apply)")
            ->info()
            ->send();
    }
}
