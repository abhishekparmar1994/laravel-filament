<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Models\CashSettlement;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;
use UnitEnum;

class ManageCashSettlements extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static string|UnitEnum|null $navigationGroup = 'Operations';

    protected static ?string $navigationLabel = 'COD Settlements';

    protected static ?int $navigationSort = 3;

    protected static ?string $title = 'COD Cash Collection & Reconciliation';

    protected string $view = 'filament.pages.manage-cash-settlements';

    public string $date = '';

    public string $status = '';

    public static function canAccess(): bool
    {
        return auth()->user()?->hasPermission('cash_settlements.verify') ?? false;
    }

    public function mount(): void
    {
        $this->date = '';
    }

    /**
     * @return Collection<int, CashSettlement>
     */
    public function getSettlements(): Collection
    {
        return CashSettlement::query()
            ->with(['deliveryBoy', 'verifiedBy'])
            ->when($this->date !== '', fn ($q) => $q->whereDate('date', $this->date))
            ->when($this->status !== '', fn ($q) => $q->where('status', $this->status))
            ->orderByDesc('date')
            ->limit(50)
            ->get();
    }

    public function verifySettlement(int $id): void
    {
        if (! static::canAccess()) {
            abort(403);
        }

        $settlement = CashSettlement::query()->findOrFail($id);

        $settlement->forceFill([
            'submitted_amount' => (float) $settlement->submitted_amount > 0
                ? $settlement->submitted_amount
                : $settlement->cod_collected_amount,
            'status' => 'verified',
            'verified_by_user_id' => auth('web')->id(),
        ])->save();

        Notification::make()
            ->title("Verified COD settlement for {$settlement->deliveryBoy?->name}")
            ->success()
            ->send();
    }
}
