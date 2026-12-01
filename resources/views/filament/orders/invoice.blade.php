<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $order->order_number }} — {{ $siteName }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/brand/admin-favicon.png') }}">
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #18231a; margin: 0; padding: 24px; background: #f8faf5; }
        .sheet { max-width: 780px; margin: 0 auto; background: #fff; border: 1px solid #d5e0d2; border-radius: 12px; padding: 28px; }
        .row { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; }
        .muted { color: #5b6d5d; font-size: 13px; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; background: #e8f5e9; color: #1f6b2e; font-size: 12px; font-weight: 600; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; font-size: 11px; text-transform: uppercase; color: #5b6d5d; border-bottom: 1px solid #d5e0d2; padding: 8px; }
        td { padding: 10px 8px; border-bottom: 1px solid #eef2ec; font-size: 14px; }
        .right { text-align: right; }
        .totals { margin-top: 16px; margin-left: auto; width: 280px; }
        .totals div { display: flex; justify-content: space-between; padding: 4px 0; font-size: 14px; }
        .grand { border-top: 2px solid #1f6b2e; margin-top: 6px; padding-top: 8px !important; font-weight: 700; font-size: 16px !important; color: #1f6b2e; }
        .no-print { margin-bottom: 16px; text-align: right; }
        .btn { background: #1f6b2e; color: #fff; border: 0; padding: 8px 16px; border-radius: 8px; cursor: pointer; font-weight: 600; }
        @media print { body { background: #fff; padding: 0; } .sheet { border: 0; } .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="sheet">
        <div class="no-print">
            <button class="btn" onclick="window.print()">Print Invoice</button>
        </div>
        <div class="row">
            <div>
                <img src="{{ asset('images/brand/admin-wordmark.png') }}" alt="{{ $siteName }}" style="height:44px;width:auto;margin-bottom:6px;display:block;">
                <div class="muted">Fresh Vegetable &amp; Produce Delivery</div>
                @if ($supportPhone !== '')
                    <div class="muted">Support: {{ $supportPhone }}</div>
                @endif
            </div>
            <div class="right">
                <div style="font-size:20px;font-weight:700;">INVOICE {{ $order->order_number }}</div>
                <div class="muted">Delivery Date: {{ $order->delivery_date?->format('d M Y') }}</div>
                <div class="muted">Slot: {{ $order->delivery_slot }}</div>
                <div style="margin-top:6px;"><span class="badge">{{ strtoupper(str_replace('_', ' ', $order->status)) }}</span></div>
            </div>
        </div>

        <hr style="border:0;border-top:1px solid #e4ece1;margin:20px 0;">

        <div class="row">
            <div>
                <div class="muted" style="text-transform:uppercase;font-weight:600;font-size:11px;">Billed To</div>
                <div style="font-weight:600;margin-top:4px;">{{ $order->delivery_address_snapshot['recipient_name'] ?? $order->customer?->name }}</div>
                <div class="muted">{{ $order->delivery_address_snapshot['mobile'] ?? $order->customer?->mobile }}</div>
                <div class="muted">
                    {{ collect([$order->delivery_address_snapshot['address_line'] ?? null, $order->delivery_address_snapshot['landmark'] ?? null, $order->delivery_address_snapshot['pincode'] ?? null])->filter()->implode(', ') }}
                </div>
            </div>
            <div class="right">
                <div class="muted" style="text-transform:uppercase;font-weight:600;font-size:11px;">Payment Summary</div>
                <div style="margin-top:4px;font-weight:600;">{{ strtoupper($order->payment_method) }} ({{ ucfirst($order->payment_status) }})</div>
                <div class="muted">Rider: {{ $order->deliveryBoy?->name ?? 'Unassigned' }}</div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Vegetable / Produce</th>
                    <th>Pack Spec</th>
                    <th class="right">Qty</th>
                    <th class="right">Rate</th>
                    <th class="right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>
                            <div style="font-weight:600;">{{ $item->product_name_snapshot }}</div>
                            @if ($item->product_local_name_snapshot)
                                <div class="muted">{{ $item->product_local_name_snapshot }}</div>
                            @endif
                        </td>
                        <td>{{ $item->weight_label }}</td>
                        <td class="right">{{ $item->quantity }}</td>
                        <td class="right">₹{{ number_format((float) $item->unit_price, 2) }}</td>
                        <td class="right" style="font-weight:600;">₹{{ number_format((float) $item->line_total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <div><span>Items Subtotal</span><span>₹{{ number_format((float) $order->subtotal, 2) }}</span></div>
            @if ((float) $order->discount_amount > 0)
                <div><span>Discount</span><span>-₹{{ number_format((float) $order->discount_amount, 2) }}</span></div>
            @endif
            <div><span>Delivery Fee</span><span>{{ (float) $order->delivery_fee > 0 ? '₹'.number_format((float) $order->delivery_fee, 2) : 'FREE' }}</span></div>
            <div class="grand"><span>Grand Total</span><span>₹{{ number_format((float) $order->grand_total, 2) }}</span></div>
        </div>
    </div>
</body>
</html>
