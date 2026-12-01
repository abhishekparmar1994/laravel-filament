@props([
    'size' => 'sm',
])

@php
    use App\Models\Setting;

    $siteName = (string) Setting::getValue('site_name', config('app.name', 'Balaji Enterprise'));
    $isLarge = $size === 'md';
@endphp

<div class="inline-flex items-center gap-3 select-none">
    <img
        src="{{ asset('images/brand/admin-favicon.png') }}"
        alt="{{ $siteName }}"
        @class([
            'shrink-0 rounded-xl object-contain shadow-xs',
            'h-12 w-12' => $isLarge,
            'h-10 w-10' => ! $isLarge,
        ])
    />

    <div class="h-8 w-px shrink-0 bg-[#d5dcd3] dark:bg-white/15"></div>

    <div class="flex flex-col justify-center leading-none">
        <span @class([
            'font-bold tracking-tight text-[#191c1a] dark:text-white',
            'text-xl' => $isLarge,
            'text-[15px]' => ! $isLarge,
        ])>
            {{ $siteName }}
        </span>
        <span @class([
            'mt-1 font-medium uppercase tracking-[0.14em] text-[#40493d] dark:text-gray-300',
            'text-[10px]' => $isLarge,
            'text-[8.5px]' => ! $isLarge,
        ])>
            {{ __('Administration & Dispatch') }}
        </span>
        <div class="mt-1.5 flex items-center gap-1.5">
            <span @class([
                'h-[2.5px] rounded-full bg-[#2e7d32]',
                'w-12' => $isLarge,
                'w-9' => ! $isLarge,
            ])></span>
            <span @class([
                'h-[2.5px] rounded-full bg-[#e67e22]',
                'w-5' => $isLarge,
                'w-4' => ! $isLarge,
            ])></span>
        </div>
    </div>
</div>
