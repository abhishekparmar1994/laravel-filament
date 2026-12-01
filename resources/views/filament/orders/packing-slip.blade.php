<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Packing Slip {{ $order->order_number }} — {{ $siteName }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/brand/admin-favicon.png') }}">
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #18231a; margin: 0; padding: 24px; background: #f8faf5; }
        .sheet { max-width: 680px; margin: 0 auto; background: #fff; border: 2px dashed #9cb398; border-radius: 12px; padding: 24px; }
        .row { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; }
        .muted { color: #5b6d5d; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th { text-align: left; font-size: 11px; text-transform: uppercase; color: #5b6d5d; border-bottom: 1px solid #d5e0d2; padding: 8px; }
        td { padding: 10px 8px; border-bottom: 1px solid #eef2ec; font-size: 14px; }
        .box { display: inline-block; width: 16px; height: 16px; border: 2px solid #1f6b2e; border-radius: 4px; vertical-align: middle; }
        .note { margin-top: 16px; padding: 12px; border-radius: 8px; background: #fef3c7; border: 1px solid #f59e0b; font-size: 13px; }
        .no-print { margin-bottom: 14px; text-align: right; }
        .btn { background: #1f6b2e; color: #fff; border: 0; padding: 8px 16px; border-radius: 8px; cursor: pointer; font-weight: 600; }
        @media print { body { background: #fff; padding: 0; } .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="sheet">
        <div class="no-print">
            <button class="btn" onclick="window.print()">Print Packing Slip</button>
        </div>
        <div class="row">
            <div>
                <img src="{{ asset('images/brand/admin-wordmark.png') }}" alt="{{ $siteName }}" style="height:36px;width:auto;margin-bottom:6px;display:block;">
                <div class="muted" style="font-weight:700;text-transform:uppercase;">Packhouse Crate Slip</div>
                <h1 style="margin:2px 0;color:#1f6b2e;">{{ $order->order_number }}</h1>
                <div class="muted">Slot: {{ $order->delivery_slot }} • {{ $order->delivery_date?->format('d M Y') }}</div>
            </div>
            <div style="text-align:right;">
                <div style="font-size:18px;font-weight:700;">{{ number_format($totalWeightKg, 2) }} kg</div>
                <div class="muted">{{ $order->items->count() }} Items • {{ strtoupper($order->payment_method) }} {{ $order->payment_method === 'cod' && !$order->cod_collected ? '(Collect ₹'.number_format((float)$order->grand_total, 2).')' : '(PAID)' }}</div>
                <div class="muted">Rider: {{ $order->deliveryBoy?->name ?? 'Unassigned' }}</div>
            </div>
        </div>

        <hr style="border:0;border-top:1px solid #e4ece1;margin:14px 0;">
        <div>
            <strong>{{ $order->delivery_address_snapshot['recipient_name'] ?? $order->customer?->name }}</strong>
            ({{ $order->delivery_address_snapshot['mobile'] ?? $order->customer?->mobile }})
            <div class="muted">
                {{ collect([$order->delivery_address_snapshot['address_line'] ?? null, $order->delivery_address_snapshot['landmark'] ?? null, $order->delivery_address_snapshot['pincode'] ?? null])->filter()->implode(', ') }}
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width:32px;">QC</th>
                    <th>Produce Item</th>
                    <th>Pack Spec</th>
                    <th style="text-align:right;">Qty</th>
                    <th style="text-align:right;">Net Wt (kg)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td><span class="box"></span></td>
                        <td>
                            <strong>{{ $item->product_name_snapshot }}</strong>
                            @if ($item->product_local_name_snapshot)
                                <div class="muted">{{ $item->product_local_name_snapshot }}</div>
                            @endif
                        </td>
                        <td>{{ $item->weight_label }}</td>
                        <td style="text-align:right;font-weight:700;">{{ $item->quantity }}</td>
                        <td style="text-align:right;">{{ number_format((float) $item->weight_in_kg * (int) $item->quantity, 3) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if ($order->admin_notes || $order->customer_notes)
            <div class="note">
                <strong>Handling & Dispatch Notes:</strong>
                @if ($order->admin_notes)
                    <div>Admin: {{ $order->admin_notes }}</div>
                @endif
                @if ($order->customer_notes)
                    <div>Customer: {{ $order->customer_notes }}</div>
                @endif
            </div>
        @endif
    </div>
</body>
</html>
