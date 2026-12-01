<x-filament-panels::page>
    <div class="space-y-4">
        <x-filament::section>
            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-300">{{ __('Price Date') }}</label>
                    <input
                        type="date"
                        wire:model.live="date"
                        wire:change="loadPrices"
                        class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2 text-sm dark:border-white/15 dark:bg-white/5"
                    />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-300">{{ __('Category') }}</label>
                    <select
                        wire:model.live="categoryId"
                        class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2 text-sm dark:border-white/15 dark:bg-white/5"
                    >
                        <option value="">{{ __('All Categories') }}</option>
                        @foreach ($this->getCategories() as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-300">{{ __('Search Vegetable') }}</label>
                    <input
                        type="text"
                        wire:model.live.debounce.300ms="search"
                        placeholder="{{ __('Search English or Gujarati/Hindi...') }}"
                        class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2 text-sm dark:border-white/15 dark:bg-white/5"
                    />
                </div>
            </div>
        </x-filament::section>

        <x-filament::section :heading="__('Today\'s Rate Sheet (₹ / kg)')">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-gray-200 text-xs uppercase text-gray-500 dark:border-white/10">
                        <tr>
                            <th class="py-2 pr-4">{{ __('Product') }}</th>
                            <th class="py-2 pr-4">{{ __('Category') }}</th>
                            <th class="py-2 pr-4">{{ __('Yesterday (₹)') }}</th>
                            <th class="py-2 pr-4">{{ __('Today Price (₹/kg)') }}</th>
                            <th class="py-2 pr-4">{{ __('Change') }}</th>
                            <th class="py-2">{{ __('Visible') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                        @foreach ($this->getProducts() as $product)
                            @php
                                $yesterday = (float) $product->yesterday_price_per_kg;
                                $todayVal = (float) ($prices[$product->id]['today_price'] ?? $product->base_price_per_kg);
                                $pct = $yesterday > 0 ? round((($todayVal - $yesterday) / $yesterday) * 100, 1) : 0;
                                $thumb = \App\Support\MediaUrl::resolve($product->image_url);
                            @endphp
                            <tr>
                                <td class="py-3 pr-4">
                                    <div class="flex items-center gap-3">
                                        @if ($thumb)
                                            <img src="{{ $thumb }}" alt="{{ $product->name_en }}" class="h-10 w-10 shrink-0 rounded-xl object-cover border border-gray-200 dark:border-white/10" />
                                        @endif
                                        <div>
                                            <div class="font-medium text-gray-950 dark:text-white">{{ $product->name_en }}</div>
                                            @if ($product->name_local)
                                                <div class="text-xs text-gray-500">{{ $product->name_local }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 pr-4 text-xs text-gray-500">{{ $product->category?->name }}</td>
                                <td class="py-3 pr-4 text-gray-600 dark:text-gray-300">₹{{ number_format($yesterday, 2) }}</td>
                                <td class="py-3 pr-4">
                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        wire:model.lazy="prices.{{ $product->id }}.today_price"
                                        class="w-28 rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-sm dark:border-white/15 dark:bg-white/5"
                                    />
                                </td>
                                <td class="py-3 pr-4">
                                    <x-filament::badge :color="$pct > 0 ? 'danger' : ($pct < 0 ? 'success' : 'gray')">
                                        {{ $pct > 0 ? '+' : '' }}{{ $pct }}%
                                    </x-filament::badge>
                                </td>
                                <td class="py-3">
                                    <input
                                        type="checkbox"
                                        wire:model="prices.{{ $product->id }}.is_visible"
                                        class="h-4 w-4 rounded border-gray-300 text-primary-600"
                                    />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-end gap-3">
                <x-filament::button color="gray" wire:click="copyYesterdayRates">
                    {{ __('Copy Yesterday\'s Rates') }}
                </x-filament::button>
                <x-filament::button wire:click="savePrices">
                    {{ __('Save Daily Prices & Recalculate Packs') }}
                </x-filament::button>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
