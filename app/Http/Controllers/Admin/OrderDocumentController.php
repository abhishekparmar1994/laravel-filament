<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Contracts\View\View;

/**
 * Renders printable invoices and packhouse packing slips for admin order fulfillment.
 */
class OrderDocumentController extends Controller
{
    public function invoice(Order $order): View
    {
        $user = auth()->user();

        if ($user === null || (! $user->can('view', $order) && ! $user->hasPermission('orders.print'))) {
            abort(403);
        }

        $order->load(['customer', 'deliveryBoy', 'items.product', 'payments']);

        return view('filament.orders.invoice', [
            'order' => $order,
            'siteName' => (string) Setting::getValue('site_name', 'Balaji Enterprise'),
            'supportPhone' => (string) Setting::getValue('support_phone', ''),
            'supportEmail' => (string) Setting::getValue('support_email', ''),
        ]);
    }

    public function packingSlip(Order $order): View
    {
        $user = auth()->user();

        if ($user === null || (! $user->can('view', $order) && ! $user->hasPermission('orders.print'))) {
            abort(403);
        }

        $order->load(['customer', 'deliveryBoy', 'items.product']);

        $totalWeightKg = (float) $order->items->sum(
            fn ($item): float => (float) $item->weight_in_kg * (int) $item->quantity,
        );

        return view('filament.orders.packing-slip', [
            'order' => $order,
            'siteName' => (string) Setting::getValue('site_name', 'Balaji Enterprise'),
            'totalWeightKg' => round($totalWeightKg, 3),
        ]);
    }
}
