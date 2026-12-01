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

        {{ $this->table }}
    </div>
</x-filament-panels::page>
