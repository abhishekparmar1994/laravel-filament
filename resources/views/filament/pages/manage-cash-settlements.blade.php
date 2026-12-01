<x-filament-panels::page>
    <div class="space-y-4">
        <x-filament::section>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-300">Filter by Date</label>
                    <input
                        type="date"
                        wire:model.live="date"
                        class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2 text-sm dark:border-white/15 dark:bg-white/5"
                    />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-300">Status</label>
                    <select
                        wire:model.live="status"
                        class="w-full rounded-xl border border-gray-300 bg-white px-3 py-2 text-sm dark:border-white/15 dark:bg-white/5"
                    >
                        <option value="">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="submitted">Submitted</option>
                        <option value="verified">Verified</option>
                    </select>
                </div>
            </div>
        </x-filament::section>

        <x-filament::section heading="Driver Daily COD Settlements">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-gray-200 text-xs uppercase text-gray-500 dark:border-white/10">
                        <tr>
                            <th class="py-2 pr-4">Date</th>
                            <th class="py-2 pr-4">Delivery Boy</th>
                            <th class="py-2 pr-4">COD Collected</th>
                            <th class="py-2 pr-4">Submitted</th>
                            <th class="py-2 pr-4">Status</th>
                            <th class="py-2 pr-4">Verified By</th>
                            <th class="py-2">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                        @forelse ($this->getSettlements() as $settlement)
                            <tr>
                                <td class="py-2.5 pr-4">{{ $settlement->date?->toDateString() }}</td>
                                <td class="py-2.5 pr-4 font-medium">{{ $settlement->deliveryBoy?->name }}</td>
                                <td class="py-2.5 pr-4">₹{{ number_format((float) $settlement->cod_collected_amount, 2) }}</td>
                                <td class="py-2.5 pr-4">₹{{ number_format((float) $settlement->submitted_amount, 2) }}</td>
                                <td class="py-2.5 pr-4">
                                    <x-filament::badge :color="$settlement->status === 'verified' ? 'success' : ($settlement->status === 'submitted' ? 'info' : 'warning')">
                                        {{ ucfirst($settlement->status) }}
                                    </x-filament::badge>
                                </td>
                                <td class="py-2.5 pr-4 text-xs text-gray-500">{{ $settlement->verifiedBy?->name ?? '-' }}</td>
                                <td class="py-2.5">
                                    @if ($settlement->status !== 'verified')
                                        <x-filament::button size="sm" wire:click="verifySettlement({{ $settlement->id }})">
                                            Verify &amp; Settle
                                        </x-filament::button>
                                    @else
                                        <span class="text-xs text-success-600">Reconciled</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-4 text-center text-sm text-gray-500">No COD settlements found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
