<?php

declare(strict_types=1);

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\DeliveryBoy;
use App\Models\Order;
use App\Services\OrderWorkflowService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    /**
     * @return array<int, Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('assignDriver')
                ->label('Assign Driver')
                ->visible(fn (): bool => $this->record instanceof Order && ! in_array($this->record->status, [Order::STATUS_DELIVERED, Order::STATUS_CANCELLED], true) && (auth()->user()?->can('update', $this->record) ?? false))
                ->schema([
                    Select::make('delivery_boy_id')
                        ->label('Delivery Boy')
                        ->options(fn (): array => DeliveryBoy::query()->where('is_active', true)->pluck('name', 'id')->all())
                        ->required(),
                ])
                ->action(function (array $data): void {
                    if ($this->record instanceof Order) {
                        $driver = DeliveryBoy::query()->findOrFail((int) $data['delivery_boy_id']);
                        app(OrderWorkflowService::class)->assignDeliveryBoy($this->record, $driver);
                        Notification::make()->title("Assigned {$driver->name}")->success()->send();
                    }
                }),
            Action::make('cancel')
                ->label('Cancel Order')
                ->color('danger')
                ->requiresConfirmation()
                ->visible(fn (): bool => $this->record instanceof Order && ! in_array($this->record->status, [Order::STATUS_DELIVERED, Order::STATUS_CANCELLED], true) && (auth()->user()?->can('cancel', $this->record) ?? false))
                ->schema([
                    TextInput::make('reason')->required()->maxLength(255),
                ])
                ->action(function (array $data): void {
                    if ($this->record instanceof Order) {
                        app(OrderWorkflowService::class)->cancelOrder($this->record, (string) $data['reason']);
                        Notification::make()->title('Order cancelled')->success()->send();
                    }
                }),
        ];
    }
}
