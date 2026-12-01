<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Models\CashSettlement;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class ManageCashSettlements extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static string|UnitEnum|null $navigationGroup = 'Operations';

    protected static ?string $navigationLabel = 'COD Settlements';

    protected static ?int $navigationSort = 3;

    protected static ?string $title = 'COD Cash Collection & Reconciliation';

    protected string $view = 'filament.pages.manage-cash-settlements';

    public static function canAccess(): bool
    {
        return auth()->user()?->hasPermission('cash_settlements.verify') ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Driver Daily COD Settlements')
            ->query(CashSettlement::query()->with(['deliveryBoy', 'verifiedBy']))
            ->defaultSort('date', 'desc')
            ->columns([
                TextColumn::make('date')
                    ->label('Date')
                    ->date()
                    ->sortable(),
                TextColumn::make('deliveryBoy.name')
                    ->label('Delivery Boy')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('cod_collected_amount')
                    ->label('COD Collected')
                    ->money('INR')
                    ->sortable(),
                TextColumn::make('submitted_amount')
                    ->label('Submitted')
                    ->money('INR')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'verified' => 'success',
                        'submitted' => 'info',
                        default => 'warning',
                    })
                    ->sortable(),
                TextColumn::make('verifiedBy.name')
                    ->label('Verified By')
                    ->placeholder('-'),
            ])
            ->filters([
                Filter::make('date')
                    ->form([
                        DatePicker::make('date')->label('Date'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query->when(
                        $data['date'] ?? null,
                        fn (Builder $q, string $date): Builder => $q->whereDate('date', $date),
                    )),
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'submitted' => 'Submitted',
                        'verified' => 'Verified',
                    ]),
            ])
            ->recordActions([
                Action::make('verify')
                    ->label('Verify & Settle')
                    ->button()
                    ->size('sm')
                    ->visible(fn (CashSettlement $record): bool => $record->status !== 'verified')
                    ->action(fn (CashSettlement $record) => $this->verifySettlement($record->id)),
            ])
            ->emptyStateHeading('No COD settlements found.');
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

        $this->resetTable();

        Notification::make()
            ->title("Verified COD settlement for {$settlement->deliveryBoy?->name}")
            ->success()
            ->send();
    }
}
