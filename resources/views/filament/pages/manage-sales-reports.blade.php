<x-filament-panels::page>
    @php
        $summary = $this->getSummary();
        $range = $this->getDateRange();
        $topProducts = $this->getTopProducts();
    @endphp

    <div class="space-y-6">
        <x-filament::section>
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-300">Report Period</label>
                        <select
                            wire:model.live="period"
                            class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2 text-sm dark:border-white/15 dark:bg-white/5"
                        >
                            <option value="daily">Daily</option>
                            <option value="weekly">Weekly</option>
                            <option value="monthly">Monthly</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-300">Reference Date</label>
                        <input
                            type="date"
                            wire:model.live="referenceDate"
                            class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2 text-sm dark:border-white/15 dark:bg-white/5"
                        />
                    </div>
                </div>

                {{-- Export Sales CSV temporarily disabled
                <div class="flex items-center gap-3">
                    <span class="text-xs text-gray-500">{{ $range['start'] }} to {{ $range['end'] }}</span>
                    <x-filament::button wire:click="exportCsv">
                        Export Sales CSV
                    </x-filament::button>
                </div>
                --}}
            </div>
        </x-filament::section>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-filament::section heading="Gross Sales">
                <p class="text-2xl font-semibold">₹{{ number_format($summary['gross_sales'], 2) }}</p>
                <p class="mt-1 text-xs text-gray-500">{{ $summary['total_orders'] }} orders ({{ $summary['delivered_orders'] }} delivered)</p>
            </x-filament::section>
            <x-filament::section heading="COD vs Online">
                <p class="text-sm font-medium">COD: ₹{{ number_format($summary['cod_sales'], 2) }}</p>
                <p class="text-sm font-medium">Online: ₹{{ number_format($summary['online_sales'], 2) }}</p>
            </x-filament::section>
            <x-filament::section heading="Discounts &amp; Fees">
                <p class="text-sm font-medium">Discounts: ₹{{ number_format($summary['discounts'], 2) }}</p>
                <p class="text-sm font-medium">Delivery Fees: ₹{{ number_format($summary['delivery_fees'], 2) }}</p>
            </x-filament::section>
            <x-filament::section heading="Mandi Purchase Cost">
                <p class="text-2xl font-semibold">₹{{ number_format($summary['mandi_purchase_cost'], 2) }}</p>
                <p class="mt-1 text-xs text-gray-500">Cancelled orders: {{ $summary['cancelled_orders'] }}</p>
            </x-filament::section>
        </div>

        <x-filament::section heading="Top Selling Vegetables">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-gray-200 text-xs uppercase text-gray-500 dark:border-white/10">
                        <tr>
                            <th class="py-2 pr-4">Product</th>
                            <th class="py-2 pr-4">Total Sold (kg)</th>
                            <th class="py-2">Revenue (₹)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                        @forelse ($topProducts as $item)
                            <tr>
                                <td class="py-2.5 pr-4 font-medium">{{ $item->product_name }}</td>
                                <td class="py-2.5 pr-4">{{ number_format((float) $item->total_kg, 2) }} kg</td>
                                <td class="py-2.5">₹{{ number_format((float) $item->total_revenue, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-4 text-center text-sm text-gray-500">No sales recorded in this period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
