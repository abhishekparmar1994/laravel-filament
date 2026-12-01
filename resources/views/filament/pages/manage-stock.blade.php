<x-filament-panels::page>
    <div class="space-y-6">
        @if (auth()->user()?->hasPermission('stock.update'))
            <x-filament::section heading="Record Mandi Purchase / Stock Adjustment">
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-300">Product</label>
                        <select
                            wire:model="productId"
                            class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2 text-sm dark:border-white/15 dark:bg-white/5"
                        >
                            <option value="">Choose product...</option>
                            @foreach ($this->getProducts() as $product)
                                <option value="{{ $product->id }}">{{ $product->name_en }} ({{ $product->current_stock }} kg)</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-300">Movement Type</label>
                        <select
                            wire:model="reason"
                            class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2 text-sm dark:border-white/15 dark:bg-white/5"
                        >
                            <option value="purchase">Incoming Mandi Purchase (+kg)</option>
                            <option value="wastage">Wastage / Spoilage (-kg)</option>
                            <option value="manual_correction">Manual Correction (+/- kg)</option>
                            <option value="close_day">Close Day (-kg)</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-300">Quantity (kg)</label>
                        <input
                            type="number"
                            step="0.01"
                            wire:model="quantityKg"
                            placeholder="e.g. 25.00"
                            class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2 text-sm dark:border-white/15 dark:bg-white/5"
                        />
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-300">Supplier Cost (₹/kg)</label>
                        <input
                            type="number"
                            step="0.01"
                            wire:model="supplierCost"
                            placeholder="Optional"
                            class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2 text-sm dark:border-white/15 dark:bg-white/5"
                        />
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-300">Note</label>
                        <input
                            type="text"
                            wire:model="note"
                            placeholder="Mandi bill / remark"
                            class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2 text-sm dark:border-white/15 dark:bg-white/5"
                        />
                    </div>
                </div>

                <div class="mt-4 flex justify-end">
                    <x-filament::button wire:click="submitAdjustment">
                        Record Stock Movement
                    </x-filament::button>
                </div>
            </x-filament::section>
        @endif

        <x-filament::section heading="Recent Stock Ledger">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-gray-200 text-xs uppercase text-gray-500 dark:border-white/10">
                        <tr>
                            <th class="py-2 pr-4">When</th>
                            <th class="py-2 pr-4">Product</th>
                            <th class="py-2 pr-4">Reason</th>
                            <th class="py-2 pr-4">Delta (kg)</th>
                            <th class="py-2 pr-4">Balance (kg)</th>
                            <th class="py-2 pr-4">Cost (₹)</th>
                            <th class="py-2">Note</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                        @forelse ($this->getRecentMovements() as $movement)
                            <tr>
                                <td class="py-2.5 pr-4 text-xs text-gray-500">{{ $movement->created_at?->diffForHumans() }}</td>
                                <td class="py-2.5 pr-4 font-medium">{{ $movement->product?->name_en }}</td>
                                <td class="py-2.5 pr-4">
                                    <x-filament::badge color="gray">{{ $movement->reason }}</x-filament::badge>
                                </td>
                                <td class="py-2.5 pr-4">{{ $movement->change_kg }}</td>
                                <td class="py-2.5 pr-4">{{ $movement->balance_after ?? '-' }}</td>
                                <td class="py-2.5 pr-4">{{ $movement->supplier_cost ? '₹'.$movement->supplier_cost : '-' }}</td>
                                <td class="py-2.5 text-xs text-gray-500">{{ $movement->note ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-4 text-center text-sm text-gray-500">No stock movements recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
