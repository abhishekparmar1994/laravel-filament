<?php

declare(strict_types=1);

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\DeliveryBoy;
use App\Models\Order;
use App\Services\OrderWorkflowService;
use DomainException;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    protected string $view = 'filament.resources.orders.pages.view-order';

    public string $adminNotes = '';

    public string $itemsTab = 'all';

    public function mount(int|string $record): void
    {
        parent::mount($record);

        if ($this->record instanceof Order) {
            $this->record->loadMissing(['customer', 'deliveryBoy', 'items.product', 'payments']);
            $this->adminNotes = (string) ($this->record->admin_notes ?? '');
        }
    }

    public function getTitle(): string|Htmlable
    {
        if ($this->record instanceof Order) {
            return __('Order')." {$this->record->order_number}";
        }

        return parent::getTitle();
    }

    /**
     * @return array<int, Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('printInvoice')
                ->label(__('Print Invoice'))
                ->icon(Heroicon::OutlinedDocumentText)
                ->color('gray')
                ->visible(fn (): bool => $this->record instanceof Order && (auth()->user()?->hasPermission('orders.print') || auth()->user()?->can('view', $this->record)))
                ->url(fn (): string => route('admin.orders.invoice', ['order' => $this->record]), shouldOpenInNewTab: true),
            // Disabled for now per user request: Print Packing Slip action.
            // Action::make('printPackingSlip')
            //     ->label(__('Print Packing Slip'))
            //     ->icon(Heroicon::OutlinedTag)
            //     ->color('gray')
            //     ->visible(fn (): bool => $this->record instanceof Order && (auth()->user()?->hasPermission('orders.print') || auth()->user()?->can('view', $this->record)))
            //     ->url(fn (): string => route('admin.orders.packing-slip', ['order' => $this->record]), shouldOpenInNewTab: true),
            Action::make('assignDriver')
                ->label(fn (): string => $this->record instanceof Order && $this->record->delivery_boy_id ? __('Change Rider') : __('Assign Driver'))
                ->icon(Heroicon::OutlinedTruck)
                ->color('primary')
                ->visible(fn (): bool => $this->record instanceof Order && ! in_array($this->record->status, [Order::STATUS_DELIVERED, Order::STATUS_CANCELLED], true) && (auth()->user()?->can('update', $this->record) ?? false))
                ->schema([
                    Select::make('delivery_boy_id')
                        ->label(__('Delivery Boy'))
                        ->options(fn (): array => DeliveryBoy::query()->where('is_active', true)->orderBy('name')->pluck('name', 'id')->all())
                        ->default(fn (): ?int => $this->record instanceof Order ? $this->record->delivery_boy_id : null)
                        ->searchable()
                        ->required(),
                ])
                ->action(function (array $data): void {
                    if ($this->record instanceof Order) {
                        $driver = DeliveryBoy::query()->findOrFail((int) $data['delivery_boy_id']);
                        app(OrderWorkflowService::class)->assignDeliveryBoy($this->record, $driver);
                        $this->record->refresh()->load(['customer', 'deliveryBoy', 'items.product', 'payments']);
                        Notification::make()->title("Assigned {$driver->name}")->success()->send();
                    }
                }),
            Action::make('cancel')
                ->label(__('Cancel Order'))
                ->icon(Heroicon::OutlinedXCircle)
                ->color('danger')
                ->requiresConfirmation()
                ->visible(fn (): bool => $this->record instanceof Order && ! in_array($this->record->status, [Order::STATUS_DELIVERED, Order::STATUS_CANCELLED], true) && (auth()->user()?->can('cancel', $this->record) ?? false))
                ->schema([
                    TextInput::make('reason')->required()->maxLength(255),
                ])
                ->action(function (array $data): void {
                    if ($this->record instanceof Order) {
                        app(OrderWorkflowService::class)->cancelOrder($this->record, (string) $data['reason']);
                        $this->record->refresh()->load(['customer', 'deliveryBoy', 'items.product', 'payments']);
                        Notification::make()->title('Order cancelled')->success()->send();
                    }
                }),
        ];
    }

    public function advanceStatus(string $nextStatus): void
    {
        if (! $this->record instanceof Order || ! (auth()->user()?->can('update', $this->record) ?? false)) {
            abort(403);
        }

        try {
            app(OrderWorkflowService::class)->transitionStatus($this->record, $nextStatus);
            $this->record->refresh()->load(['customer', 'deliveryBoy', 'items.product', 'payments']);
            Notification::make()->title('Order moved to '.str_replace('_', ' ', ucfirst($nextStatus)))->success()->send();
        } catch (DomainException $e) {
            Notification::make()->title($e->getMessage())->danger()->send();
        }
    }

    public function saveAdminNotes(): void
    {
        if (! $this->record instanceof Order || ! (auth()->user()?->can('update', $this->record) ?? false)) {
            abort(403);
        }

        $this->record->forceFill(['admin_notes' => trim($this->adminNotes) !== '' ? trim($this->adminNotes) : null])->save();
        $this->record->refresh();

        Notification::make()->title('Packer & dispatch notes saved')->success()->send();
    }

    public function markCodCollected(): void
    {
        if (! $this->record instanceof Order || ! (auth()->user()?->can('update', $this->record) ?? false)) {
            abort(403);
        }

        if ($this->record->payment_method !== 'cod' || $this->record->cod_collected) {
            return;
        }

        $this->record->forceFill([
            'cod_collected' => true,
            'payment_status' => 'paid',
        ])->save();

        $this->record->refresh()->load(['customer', 'deliveryBoy', 'items.product', 'payments']);

        Notification::make()->title("Marked ₹{$this->record->grand_total} COD as collected")->success()->send();
    }

    public function getMapUrl(): ?string
    {
        if (! $this->record instanceof Order) {
            return null;
        }

        $snap = $this->record->delivery_address_snapshot ?? [];

        if (! empty($snap['latitude']) && ! empty($snap['longitude'])) {
            return "https://www.google.com/maps/search/?api=1&query={$snap['latitude']},{$snap['longitude']}";
        }

        $query = urlencode(implode(' ', array_filter([
            $snap['address_line'] ?? '',
            $snap['landmark'] ?? '',
            $snap['pincode'] ?? '',
        ])));

        return $query !== '' ? "https://www.google.com/maps/search/?api=1&query={$query}" : null;
    }
}
