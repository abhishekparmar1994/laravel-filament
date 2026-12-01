@php
    use App\Models\Order;
    use App\Support\MediaUrl;

    /** @var Order $order */
    $order = $this->record->loadMissing(['customer', 'deliveryBoy', 'items.product', 'payments']);
    $snap = is_array($order->delivery_address_snapshot) ? $order->delivery_address_snapshot : [];
    $timeline = is_array($order->timeline) ? $order->timeline : [];
    $totalWeightKg = (float) $order->items->sum(fn ($item): float => (float) $item->weight_in_kg * (int) $item->quantity);

    $stages = [
        Order::STATUS_CONFIRMED => ['label' => __('Confirmed'), 'key' => 'confirmed_at'],
        Order::STATUS_PREPARING => ['label' => __('Preparing (In Crate)'), 'key' => 'preparing_at'],
        Order::STATUS_OUT_FOR_DELIVERY => ['label' => __('Out for Delivery'), 'key' => 'out_for_delivery_at'],
        Order::STATUS_DELIVERED => ['label' => __('Delivered'), 'key' => 'delivered_at'],
    ];

    $stageOrder = [
        Order::STATUS_PENDING => 0,
        Order::STATUS_CONFIRMED => 1,
        Order::STATUS_PREPARING => 2,
        Order::STATUS_OUT_FOR_DELIVERY => 3,
        Order::STATUS_DELIVERED => 4,
    ];
    $currentStageIndex = $stageOrder[$order->status] ?? 0;

    $customerName = $snap['recipient_name'] ?? $order->customer?->name ?? 'Customer';
    $customerMobile = $snap['mobile'] ?? $order->customer?->mobile ?? '-';
    $customerInitials = collect(explode(' ', trim((string) $customerName)))
        ->filter()
        ->take(2)
        ->map(fn (string $part): string => strtoupper(substr($part, 0, 1)))
        ->implode('') ?: 'CU';

    $customerOrderCount = $order->customer ? $order->customer->orders()->count() : 0;
    $customerLifetimeSpend = $order->customer ? (float) $order->customer->orders()->where('status', '!=', Order::STATUS_CANCELLED)->sum('grand_total') : 0.0;
    $driver = $order->deliveryBoy;
    $driverPhoto = MediaUrl::resolve($driver?->photo_url);
    $mapUrl = $this->getMapUrl();
@endphp

<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Order Metadata Bar --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-xs dark:border-white/10 dark:bg-gray-900">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="text-xl font-bold tracking-tight text-gray-950 dark:text-white">{{ $order->order_number }}</span>
                        <x-filament::badge :color="match ($order->status) {
                            Order::STATUS_CONFIRMED => 'info',
                            Order::STATUS_PREPARING => 'warning',
                            Order::STATUS_OUT_FOR_DELIVERY => 'primary',
                            Order::STATUS_DELIVERED => 'success',
                            Order::STATUS_CANCELLED => 'danger',
                            default => 'gray',
                        }">
                            {{ __(ucwords(str_replace('_', ' ', $order->status))) }}
                        </x-filament::badge>
                        <x-filament::badge color="success">
                            {{ __('Slot') }}: {{ $order->delivery_slot }}
                        </x-filament::badge>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        {{ __('Placed') }} {{ $order->created_at?->format('d M Y, h:i A') }}
                        • {{ __('Delivery Date') }}: {{ $order->delivery_date?->format('d M Y') }}
                        • {{ __(ucfirst($order->fulfillment_type)) }}
                    </p>
                </div>
                <div class="text-right">
                    <div class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Grand Total') }}</div>
                    <div class="text-2xl font-bold text-primary-600 dark:text-primary-400">₹{{ number_format((float) $order->grand_total, 2) }}</div>
                </div>
            </div>
        </div>

        {{-- Order Progress & Workflow Stage Stepper --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-xs dark:border-white/10 dark:bg-gray-900">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-semibold text-gray-950 dark:text-white">{{ __('Order Progress & Route Stage') }}</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Live packhouse and rider fulfillment chain') }}</p>
                </div>
                @if ($order->status === Order::STATUS_CANCELLED)
                    <x-filament::badge color="danger">
                        {{ __('Cancelled') }}: {{ $order->cancellation_reason ?? __('No reason recorded') }}
                    </x-filament::badge>
                @endif
            </div>

            <div class="grid gap-3 sm:grid-cols-4">
                @php($stepNum = 1)
                @foreach ($stages as $stageKey => $stageInfo)
                    @php($reached = $order->status !== Order::STATUS_CANCELLED && $currentStageIndex >= $stepNum)
                    @php($isCurrent = $order->status === $stageKey)
                    <div @class([
                        'rounded-xl border p-3.5 transition',
                        'border-primary-500/40 bg-primary-50/70 dark:border-primary-400/30 dark:bg-primary-950/30' => $reached,
                        'border-gray-200 bg-gray-50/60 dark:border-white/10 dark:bg-white/5' => ! $reached,
                    ])>
                        <div class="flex items-center justify-between">
                            <span @class([
                                'inline-flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold',
                                'bg-primary-600 text-white' => $reached,
                                'bg-gray-200 text-gray-600 dark:bg-white/10 dark:text-gray-300' => ! $reached,
                            ])>
                                {{ $stepNum }}
                            </span>
                            @if ($isCurrent)
                                <x-filament::badge color="primary" size="sm">{{ __('Current') }}</x-filament::badge>
                            @elseif ($reached)
                                <x-filament::badge color="success" size="sm">{{ __('Done') }}</x-filament::badge>
                            @endif
                        </div>
                        <div class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">{{ $stageInfo['label'] }}</div>
                        <div class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                            {{ $timeline[$stageInfo['key']] ?? __('Pending') }}
                        </div>
                    </div>
                    @php($stepNum++)
                @endforeach
            </div>

            @if (! in_array($order->status, [Order::STATUS_DELIVERED, Order::STATUS_CANCELLED], true) && (auth()->user()?->can('update', $order) ?? false))
                <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-gray-100 pt-4 dark:border-white/10">
                    <span class="mr-2 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ __('Advance Workflow Status:') }}</span>
                    @if ($order->status === Order::STATUS_PENDING)
                        <x-filament::button size="sm" color="info" wire:click="advanceStatus('{{ Order::STATUS_CONFIRMED }}')">
                            {{ __('Mark Confirmed') }}
                        </x-filament::button>
                    @endif
                    @if (in_array($order->status, [Order::STATUS_PENDING, Order::STATUS_CONFIRMED], true))
                        <x-filament::button size="sm" color="warning" wire:click="advanceStatus('{{ Order::STATUS_PREPARING }}')">
                            {{ __('Mark Preparing (In Crate)') }}
                        </x-filament::button>
                    @endif
                    @if (in_array($order->status, [Order::STATUS_CONFIRMED, Order::STATUS_PREPARING], true))
                        <x-filament::button size="sm" color="primary" wire:click="advanceStatus('{{ Order::STATUS_OUT_FOR_DELIVERY }}')">
                            {{ __('Mark Out for Delivery') }}
                        </x-filament::button>
                    @endif
                    @if ($order->status === Order::STATUS_OUT_FOR_DELIVERY)
                        <x-filament::button size="sm" color="success" wire:click="advanceStatus('{{ Order::STATUS_DELIVERED }}')">
                            {{ __('Mark Delivered & Closed') }}
                        </x-filament::button>
                    @endif
                </div>
            @endif
        </div>

        {{-- 2-Column Main Workspace --}}
        <div class="grid gap-6 lg:grid-cols-3">
            {{-- Left Column (2/3): Items + Totals + Packer Notes --}}
            <div class="space-y-6 lg:col-span-2">
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-xs dark:border-white/10 dark:bg-gray-900">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-base font-semibold text-gray-950 dark:text-white">{{ __('Order Items (:count Fresh Items)', ['count' => $order->items->count()]) }}</h2>
                            <x-filament::badge color="info">{{ __('Gross Wt') }}: {{ number_format($totalWeightKg, 2) }} kg</x-filament::badge>
                        </div>
                        <div class="inline-flex rounded-xl border border-gray-200 bg-gray-50 p-1 text-xs dark:border-white/10 dark:bg-white/5">
                            <button
                                type="button"
                                wire:click="$set('itemsTab', 'all')"
                                @class([
                                    'rounded-lg px-3 py-1 font-medium transition',
                                    'bg-white text-primary-700 shadow-xs dark:bg-gray-800 dark:text-primary-400' => $itemsTab === 'all',
                                    'text-gray-600 dark:text-gray-300' => $itemsTab !== 'all',
                                ])
                            >
                                {{ __('All Produce (:count)', ['count' => $order->items->count()]) }}
                            </button>
                            <button
                                type="button"
                                wire:click="$set('itemsTab', 'checklist')"
                                @class([
                                    'rounded-lg px-3 py-1 font-medium transition',
                                    'bg-white text-primary-700 shadow-xs dark:bg-gray-800 dark:text-primary-400' => $itemsTab === 'checklist',
                                    'text-gray-600 dark:text-gray-300' => $itemsTab !== 'checklist',
                                ])
                            >
                                {{ __('Crate Checklist') }}
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-gray-200 text-xs uppercase text-gray-500 dark:border-white/10">
                                <tr>
                                    @if ($itemsTab === 'checklist')
                                        <th class="py-2.5 pr-3">{{ __('Pack') }}</th>
                                    @endif
                                    <th class="py-2.5 pr-4">{{ __('Vegetable / Produce') }}</th>
                                    <th class="py-2.5 pr-4">{{ __('Pack Spec') }}</th>
                                    <th class="py-2.5 pr-4 text-right">{{ __('Qty') }}</th>
                                    <th class="py-2.5 pr-4 text-right">{{ __('Rate') }}</th>
                                    <th class="py-2.5 text-right">{{ __('Line Total') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                                @foreach ($order->items as $item)
                                    @php($thumb = MediaUrl::resolve($item->product?->image_url))
                                    <tr>
                                        @if ($itemsTab === 'checklist')
                                            <td class="py-3 pr-3">
                                                <input type="checkbox" class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500" />
                                            </td>
                                        @endif
                                        <td class="py-3 pr-4">
                                            <div class="flex items-center gap-3">
                                                @if ($thumb)
                                                    <img src="{{ $thumb }}" alt="{{ $item->product_name_snapshot }}" class="h-11 w-11 shrink-0 rounded-xl object-cover border border-gray-200 dark:border-white/10" />
                                                @endif
                                                <div>
                                                    <div class="font-semibold text-gray-900 dark:text-white">{{ $item->product_name_snapshot }}</div>
                                                    @if ($item->product_local_name_snapshot)
                                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $item->product_local_name_snapshot }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3 pr-4">
                                            <x-filament::badge color="gray">{{ $item->weight_label }}</x-filament::badge>
                                        </td>
                                        <td class="py-3 pr-4 text-right font-semibold">{{ $item->quantity }}</td>
                                        <td class="py-3 pr-4 text-right text-gray-600 dark:text-gray-300">₹{{ number_format((float) $item->unit_price, 2) }}</td>
                                        <td class="py-3 text-right font-semibold text-gray-900 dark:text-white">₹{{ number_format((float) $item->line_total, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-5 flex flex-col gap-1.5 border-t border-gray-200 pt-4 text-sm dark:border-white/10 sm:ml-auto sm:w-80">
                        <div class="flex justify-between text-gray-600 dark:text-gray-300">
                            <span>{{ __('Items Subtotal') }}</span>
                            <span>₹{{ number_format((float) $order->subtotal, 2) }}</span>
                        </div>
                        @if ((float) $order->discount_amount > 0)
                            <div class="flex justify-between text-success-600">
                                <span>{{ __('Discount') }}</span>
                                <span>-₹{{ number_format((float) $order->discount_amount, 2) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between text-gray-600 dark:text-gray-300">
                            <span>{{ __('Slot Delivery Fee') }}</span>
                            @if ((float) $order->delivery_fee > 0)
                                <span>₹{{ number_format((float) $order->delivery_fee, 2) }}</span>
                            @else
                                <x-filament::badge color="success" size="sm">{{ __('FREE') }}</x-filament::badge>
                            @endif
                        </div>
                        <div class="mt-1 flex justify-between border-t border-gray-200 pt-2 text-base font-bold text-primary-700 dark:border-white/10 dark:text-primary-400">
                            <span>{{ __('Grand Total') }}</span>
                            <span>₹{{ number_format((float) $order->grand_total, 2) }}</span>
                        </div>
                    </div>
                </div>

                {{-- Packer & Dispatch Instructions --}}
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-xs dark:border-white/10 dark:bg-gray-900">
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <div>
                            <h2 class="text-base font-semibold text-gray-950 dark:text-white">{{ __('Packer & Dispatch Instructions') }}</h2>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Internal crate handling notes visible to packhouse & admin') }}</p>
                        </div>
                    </div>

                    @if ($order->customer_notes)
                        <div class="mb-3 rounded-xl border border-amber-300/60 bg-amber-50/70 p-3 text-xs text-amber-900 dark:border-amber-500/30 dark:bg-amber-950/30 dark:text-amber-200">
                            <strong>{{ __('Customer Note:') }}</strong> {{ $order->customer_notes }}
                        </div>
                    @endif

                    <textarea
                        wire:model="adminNotes"
                        rows="3"
                        placeholder="{{ __('Add crate packing or delivery notes...') }}"
                        class="w-full rounded-xl border border-gray-300 bg-white p-3 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-white/15 dark:bg-white/5 dark:text-white"
                    ></textarea>

                    @if (auth()->user()?->can('update', $order) ?? false)
                        <div class="mt-3 flex justify-end">
                            <x-filament::button size="sm" wire:click="saveAdminNotes">
                                {{ __('Save Note') }}
                            </x-filament::button>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Right Column (1/3): Customer, Rider, Payment --}}
            <div class="space-y-6">
                {{-- Customer Card --}}
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-xs dark:border-white/10 dark:bg-gray-900">
                    <div class="mb-3 flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-gray-950 dark:text-white">{{ __('Customer Details') }}</h3>
                        <x-filament::badge color="success">{{ __(':count Orders', ['count' => $customerOrderCount]) }}</x-filament::badge>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-primary-100 text-sm font-bold text-primary-700 dark:bg-primary-900/40 dark:text-primary-300">
                            {{ $customerInitials }}
                        </div>
                        <div>
                            <div class="font-semibold text-gray-900 dark:text-white">{{ $customerName }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                {{ __('Lifetime Spend') }}: ₹{{ number_format($customerLifetimeSpend, 2) }}
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 space-y-2 border-t border-gray-100 pt-3 text-xs text-gray-600 dark:border-white/10 dark:text-gray-300">
                        <div>
                            <span class="font-semibold">{{ __('Mobile:') }}</span>
                            <a href="tel:{{ $customerMobile }}" class="text-primary-600 hover:underline">{{ $customerMobile }}</a>
                        </div>
                        <div>
                            <span class="font-semibold">{{ __('Address:') }}</span>
                            {{ collect([$snap['address_line'] ?? null, $snap['landmark'] ?? null, $snap['pincode'] ?? null])->filter()->implode(', ') ?: __('Self-Pickup at Hub') }}
                        </div>
                        @if ($mapUrl)
                            <div class="pt-1">
                                <x-filament::button size="xs" color="gray" tag="a" :href="$mapUrl" target="_blank">
                                    {{ __('Open in Google Maps') }}
                                </x-filament::button>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Fulfillment & Assigned Delivery Boy Card --}}
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-xs dark:border-white/10 dark:bg-gray-900">
                    <div class="mb-3 flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-gray-950 dark:text-white">{{ __('Fulfillment & Routing') }}</h3>
                        <x-filament::badge color="gray">{{ __(ucfirst($order->fulfillment_type)) }}</x-filament::badge>
                    </div>
                    <div class="space-y-2 text-xs text-gray-600 dark:text-gray-300">
                        <div class="flex justify-between">
                            <span>{{ __('Scheduled Window') }}</span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ $order->delivery_slot }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>{{ __('Assignment Mode') }}</span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ __('Manual Admin Assign') }}</span>
                        </div>
                    </div>

                    <div class="mt-4 border-t border-gray-100 pt-3 dark:border-white/10">
                        <div class="mb-2 flex items-center justify-between">
                            <span class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('Assigned Delivery Boy') }}</span>
                            @if (! in_array($order->status, [Order::STATUS_DELIVERED, Order::STATUS_CANCELLED], true) && (auth()->user()?->can('update', $order) ?? false))
                                <button type="button" wire:click="mountAction('assignDriver')" class="text-xs font-semibold text-primary-600 hover:underline">
                                    {{ $driver ? __('Change Rider') : __('Assign Rider') }}
                                </button>
                            @endif
                        </div>

                        @if ($driver)
                            <div class="flex items-center gap-3 rounded-xl bg-gray-50 p-3 dark:bg-white/5">
                                @if ($driverPhoto)
                                    <img src="{{ $driverPhoto }}" alt="{{ $driver->name }}" class="h-10 w-10 rounded-full object-cover" />
                                @endif
                                <div class="min-w-0 flex-1">
                                    <div class="truncate text-sm font-semibold text-gray-900 dark:text-white">{{ $driver->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $driver->mobile }} • {{ $driver->vehicle_number ?? __('Bike') }}</div>
                                </div>
                                <x-filament::badge :color="$driver->status === 'active' ? 'success' : 'gray'" size="sm">
                                    {{ __(ucfirst(str_replace('_', ' ', $driver->status))) }}
                                </x-filament::badge>
                            </div>
                        @else
                            <div class="rounded-xl border border-dashed border-amber-300 bg-amber-50/50 p-3 text-xs text-amber-800 dark:border-amber-500/40 dark:bg-amber-950/20 dark:text-amber-200">
                                {{ __('No rider assigned yet. Click Assign Rider above.') }}
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Payment & Settlement Card --}}
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-xs dark:border-white/10 dark:bg-gray-900">
                    <div class="mb-3 flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-gray-950 dark:text-white">{{ __('Payment & Settlement') }}</h3>
                        <x-filament::badge :color="$order->payment_status === 'paid' ? 'success' : 'warning'">
                            {{ __(ucfirst($order->payment_status)) }}
                        </x-filament::badge>
                    </div>
                    <div class="space-y-2 text-xs text-gray-600 dark:text-gray-300">
                        <div class="flex justify-between">
                            <span>{{ __('Method') }}</span>
                            <span class="font-semibold uppercase text-gray-900 dark:text-white">{{ $order->payment_method }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>{{ $order->payment_method === 'cod' && ! $order->cod_collected ? __('Amount to Collect') : __('Amount Settled') }}</span>
                            <span class="font-bold text-gray-900 dark:text-white">₹{{ number_format((float) $order->grand_total, 2) }}</span>
                        </div>
                        @if ($order->failure_reason)
                            <div class="rounded-lg bg-red-50 p-2 text-red-700 dark:bg-red-950/30 dark:text-red-300">
                                <strong>{{ __('Delivery Issue:') }}</strong> {{ $order->failure_reason }}
                            </div>
                        @endif
                    </div>

                    @if ($order->payment_method === 'cod' && ! $order->cod_collected && $order->status !== Order::STATUS_CANCELLED && (auth()->user()?->can('update', $order) ?? false))
                        <div class="mt-4">
                            <x-filament::button size="sm" color="success" class="w-full" wire:click="markCodCollected">
                                {{ __('Mark COD as Collected') }} (₹{{ number_format((float) $order->grand_total, 2) }})
                            </x-filament::button>
                        </div>
                    @endif

                    @if ($order->payments->isNotEmpty())
                        <div class="mt-4 space-y-1.5 border-t border-gray-100 pt-3 text-xs dark:border-white/10">
                            <div class="font-semibold text-gray-500">{{ __('Gateway Transactions') }}</div>
                            @foreach ($order->payments as $payment)
                                <div class="flex justify-between text-gray-600 dark:text-gray-300">
                                    <span>{{ strtoupper($payment->gateway) }} ({{ __($payment->status) }})</span>
                                    <span class="font-mono">{{ $payment->gateway_payment_id ?? $payment->gateway_order_id ?? '-' }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
