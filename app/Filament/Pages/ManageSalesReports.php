<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StockMovement;
use App\Support\CsvSanitizer;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;
use UnitEnum;

class ManageSalesReports extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static string|UnitEnum|null $navigationGroup = 'Reports';

    protected static ?string $navigationLabel = 'Sales Reports';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Sales & Revenue Reports';

    protected string $view = 'filament.pages.manage-sales-reports';

    public string $period = 'daily';

    public string $referenceDate = '';

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function canAccess(): bool
    {
        // Feature temporarily disabled for all users:
        // return auth()->user()?->hasPermission('reports.view') ?? false;
        return false;
    }

    public function mount(): void
    {
        $this->referenceDate = now()->toDateString();
    }

    /**
     * @return array{start: string, end: string}
     */
    public function getDateRange(): array
    {
        $date = Carbon::parse($this->referenceDate !== '' ? $this->referenceDate : now()->toDateString());

        return match ($this->period) {
            'weekly' => ['start' => $date->copy()->startOfWeek()->toDateString(), 'end' => $date->copy()->endOfWeek()->toDateString()],
            'monthly' => ['start' => $date->copy()->startOfMonth()->toDateString(), 'end' => $date->copy()->endOfMonth()->toDateString()],
            default => ['start' => $date->toDateString(), 'end' => $date->toDateString()],
        };
    }

    /**
     * @return array{
     *   total_orders: int,
     *   delivered_orders: int,
     *   cancelled_orders: int,
     *   gross_sales: float,
     *   discounts: float,
     *   delivery_fees: float,
     *   cod_sales: float,
     *   online_sales: float,
     *   mandi_purchase_cost: float
     * }
     */
    public function getSummary(): array
    {
        $range = $this->getDateRange();

        $orders = Order::query()
            ->whereDate('delivery_date', '>=', $range['start'])
            ->whereDate('delivery_date', '<=', $range['end'])
            ->get();

        $activeOrders = $orders->where('status', '!=', Order::STATUS_CANCELLED);

        $mandiCost = (float) StockMovement::query()
            ->where('reason', 'purchase')
            ->whereDate('created_at', '>=', $range['start'])
            ->whereDate('created_at', '<=', $range['end'])
            ->selectRaw('SUM(change_kg * COALESCE(supplier_cost, 0)) as total_cost')
            ->value('total_cost');

        return [
            'total_orders' => $orders->count(),
            'delivered_orders' => $orders->where('status', Order::STATUS_DELIVERED)->count(),
            'cancelled_orders' => $orders->where('status', Order::STATUS_CANCELLED)->count(),
            'gross_sales' => round((float) $activeOrders->sum('grand_total'), 2),
            'discounts' => round((float) $activeOrders->sum('discount_amount'), 2),
            'delivery_fees' => round((float) $activeOrders->sum('delivery_fee'), 2),
            'cod_sales' => round((float) $activeOrders->where('payment_method', 'cod')->sum('grand_total'), 2),
            'online_sales' => round((float) $activeOrders->where('payment_method', '!=', 'cod')->sum('grand_total'), 2),
            'mandi_purchase_cost' => round($mandiCost, 2),
        ];
    }

    /**
     * @return Collection<int, object>
     */
    public function getTopProducts(): Collection
    {
        $range = $this->getDateRange();

        return OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereDate('orders.delivery_date', '>=', $range['start'])
            ->whereDate('orders.delivery_date', '<=', $range['end'])
            ->where('orders.status', '!=', Order::STATUS_CANCELLED)
            ->selectRaw('order_items.product_name_snapshot as product_name, SUM(order_items.weight_in_kg * order_items.quantity) as total_kg, SUM(order_items.line_total) as total_revenue')
            ->groupBy('order_items.product_name_snapshot')
            ->orderByDesc('total_revenue')
            ->limit(15)
            ->get();
    }

    public function exportCsv(): StreamedResponse
    {
        if (! static::canAccess()) {
            abort(403);
        }

        $range = $this->getDateRange();
        $filename = "sales-report-{$this->period}-{$range['start']}-to-{$range['end']}.csv";

        return response()->streamDownload(function () use ($range): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            fputcsv($handle, ['Order #', 'Delivery Date', 'Customer', 'Status', 'Payment Method', 'Payment Status', 'Subtotal', 'Discount', 'Delivery Fee', 'Grand Total']);

            Order::query()
                ->with('customer')
                ->whereDate('delivery_date', '>=', $range['start'])
                ->whereDate('delivery_date', '<=', $range['end'])
                ->orderBy('delivery_date')
                ->chunk(200, function ($orders) use ($handle): void {
                    foreach ($orders as $order) {
                        fputcsv($handle, CsvSanitizer::row([
                            $order->order_number,
                            $order->delivery_date?->toDateString(),
                            $order->customer?->name,
                            $order->status,
                            $order->payment_method,
                            $order->payment_status,
                            $order->subtotal,
                            $order->discount_amount,
                            $order->delivery_fee,
                            $order->grand_total,
                        ]));
                    }
                });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
