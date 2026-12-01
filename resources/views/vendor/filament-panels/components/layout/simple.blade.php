@props([
    'after' => null,
    'heading' => null,
    'subheading' => null,
])

@php
    use App\Models\Setting;
    use Filament\Livewire\SimpleUserMenu;
    use Filament\Support\Enums\Width;
    use Filament\Support\Facades\FilamentView;
    use Filament\View\PanelsRenderHook;

    $livewire ??= null;

    $renderHookScopes = $livewire?->getRenderHookScopes();
    $maxContentWidth ??= (filament()->getSimplePageMaxContentWidth() ?? Width::Large);

    if (is_string($maxContentWidth)) {
        $maxContentWidth = Width::tryFrom($maxContentWidth) ?? $maxContentWidth;
    }

    $siteName = (string) Setting::getValue('site_name', config('app.name', 'Balaji Enterprise'));
    $siteTagline = (string) Setting::getValue('site_tagline', __('Fresh Vegetables Home Delivery & Wholesale Hub'));
    $supportPhone = (string) Setting::getValue('support_phone', '+91 98250 12345');
    $deliverySlot = (string) Setting::getValue('default_delivery_slot', '8:00 AM - 12:00 PM');
@endphp

<x-filament-panels::layout.base :livewire="$livewire">
    <div
        class="fi-simple-layout balaji-auth-shell relative flex min-h-dvh flex-col justify-between overflow-x-hidden bg-[#f8faf5] text-[#191c1a] dark:bg-[#0b110c] dark:text-white">
        {{-- Subtle Organic Background Glows --}}
        <div
            class="pointer-events-none fixed left-1/4 top-0 -z-10 h-[520px] w-[520px] -translate-y-2/5 rounded-full bg-[#a3f69c]/25 blur-3xl dark:bg-[#2e7d32]/15">
        </div>
        <div
            class="pointer-events-none fixed bottom-0 right-10 -z-10 h-[440px] w-[440px] rounded-full bg-emerald-100/50 blur-3xl dark:bg-emerald-950/25">
        </div>

        @if (($hasTopbar ?? true) && filament()->auth()->check())
            <a href="#fi-main-content" class="fi-skip-link fi-sr-only">
                {{ __('filament-panels::layout.skip_to_content.label') }}
            </a>
        @endif

        {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_START, scopes: $renderHookScopes) }}

        {{-- Top Global Auth Header Bar matching Stitch --}}
        <header
            class="sticky top-0 z-30 w-full border-b border-[#e7e9e4] bg-white/90 px-4 py-3 shadow-xs backdrop-blur-md dark:border-white/10 dark:bg-gray-900/90 lg:px-10">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#0d631b] to-[#2e7d32] text-white shadow-md shadow-emerald-950/15">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path
                                d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span
                                class="text-base font-bold tracking-tight text-[#191c1a] dark:text-white">{{ $siteName }}</span>
                            <span
                                class="rounded-full bg-[#0d631b]/10 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#0d631b] dark:bg-emerald-500/20 dark:text-emerald-300">
                                {{ __('Terminal Portal') }}
                            </span>
                        </div>
                        <p class="hidden text-xs text-[#556158] dark:text-gray-400 sm:block">{{ $siteTagline }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 text-xs font-medium sm:gap-3">
                    <div
                        class="hidden items-center gap-1.5 rounded-full border border-[#bfcaba]/45 bg-[#f2f4ef] px-3 py-1.5 text-[#40493d] dark:border-white/15 dark:bg-white/5 dark:text-gray-300 md:flex">
                        <svg class="h-4 w-4 text-[#0d631b] dark:text-emerald-400" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                        <span>{{ __('Morning Slot:') }} <strong
                                class="font-semibold text-[#191c1a] dark:text-white">{{ $deliverySlot }}</strong></span>
                    </div>

                    @if (filled($supportPhone))
                        <a class="hidden items-center gap-1.5 py-1 text-[#556158] transition-colors hover:text-[#0d631b] dark:text-gray-300 dark:hover:text-emerald-300 sm:flex"
                            href="tel:{{ preg_replace('/\s+/', '', $supportPhone) }}">
                            <span>{{ __('Support:') }} <strong
                                    class="font-semibold text-[#191c1a] dark:text-white">{{ $supportPhone }}</strong></span>
                        </a>
                    @endif

                    @include('filament.components.locale-switcher')

                    @if (($hasTopbar ?? true) && filament()->auth()->check())
                        <div class="flex items-center gap-x-2">
                            @if (filament()->hasDatabaseNotifications())
                                @livewire(filament()->getDatabaseNotificationsLivewireComponent(), [
                                    'lazy' => filament()->hasLazyLoadedDatabaseNotifications(),
                                    'position' => \Filament\Enums\DatabaseNotificationsPosition::Topbar,
                                ])
                            @endif

                            @if (filament()->hasUserMenu())
                                @livewire(SimpleUserMenu::class)
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </header>

        {{-- Main 2-Column Split Card matching Stitch --}}
        <div class="fi-simple-main-ctn flex w-full grow items-center justify-center p-4 sm:p-6 lg:p-10">
            <main id="fi-main-content" tabindex="-1" class="fi-simple-main w-full max-w-5xl">
                <div
                    class="grid w-full grid-cols-1 overflow-hidden rounded-3xl border border-[#e7e9e4] bg-white shadow-2xl shadow-emerald-950/10 dark:border-white/10 dark:bg-gray-900 md:min-h-[560px] md:grid-cols-12">
                    {{-- Left Column: Deep Forest Green Mandi Operations Showcase (5/12) --}}
                    <div
                        class="relative flex flex-col justify-between overflow-hidden bg-[#0a4214] bg-gradient-to-br from-[#083c11] via-[#104e19] to-[#062c0c] p-8 text-white md:col-span-5 lg:p-10">
                        <div
                            class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-emerald-400/15 blur-3xl">
                        </div>
                        <div
                            class="pointer-events-none absolute -left-20 bottom-10 h-64 w-64 rounded-full bg-[#88d982]/15 blur-3xl">
                        </div>
                        <svg width="100%" height="100%" class="pointer-events-none absolute inset-0 h-full w-full opacity-[0.06]"
                            xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <defs>
                                <pattern height="48" id="mandi-grid" patternUnits="userSpaceOnUse" width="48">
                                    <path d="M 48 0 L 0 0 0 48" fill="none" stroke="currentColor" stroke-width="1.2">
                                    </path>
                                    <circle cx="24" cy="24" fill="currentColor" r="2.5"></circle>
                                </pattern>
                            </defs>
                            <rect fill="url(#mandi-grid)" height="100%" width="100%"></rect>
                        </svg>

                        {{-- Brand Identity --}}
                        <div class="relative z-10">
                            <div class="mb-5 flex items-center gap-3.5">
                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-2xl border border-white/20 bg-white/10 shadow-lg shadow-black/20 backdrop-blur-md">
                                    <svg class="h-6 w-6 text-[#a3f69c]" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 2L2 7l10 5 10-5-10-5z" />
                                        <path d="m2 17 10 5 10-5" />
                                        <path d="m2 12 10 5 10-5" />
                                    </svg>
                                </div>
                                <div>
                                    <span
                                        class="mb-1 inline-block rounded-full bg-[#a3f69c] px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-[#003308] shadow-xs">
                                        {{ __('APMC Terminal Hub') }}
                                    </span>
                                    <h2 class="text-xl font-bold leading-tight tracking-tight text-white">
                                        {{ $siteName }}
                                    </h2>
                                </div>
                            </div>

                            <div class="mt-3 space-y-2">
                                <p class="text-base font-bold leading-snug text-emerald-100">
                                    {{ __('Fresh Vegetables Delivered Daily to Homes & Vendors') }}
                                </p>
                                <p class="text-xs leading-relaxed text-emerald-200/80">
                                    {{ __('Centralized dispatch, daily mandi rate calibration, manual rider allocation, and COD settlement for packhouse managers.') }}
                                </p>
                            </div>
                        </div>

                        {{-- Mid Section: Frosted Feature Highlights --}}
                        <div class="relative z-10 my-6 space-y-3">
                            <div
                                class="flex items-start gap-3 rounded-2xl border border-white/15 bg-white/10 p-3.5 backdrop-blur-md">
                                <div
                                    class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl border border-[#a3f69c]/30 bg-[#88d982]/25 text-[#a3f69c]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        aria-hidden="true">
                                        <circle cx="12" cy="12" r="10" />
                                        <polyline points="12 6 12 12 16 14" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-white">{{ __('Morning Slot Fulfillment') }}
                                    </div>
                                    <p class="mt-0.5 text-[11px] leading-relaxed text-emerald-200/80">
                                        {{ __('Batch crate packing & dispatch for :slot daily deliveries.', ['slot' => $deliverySlot]) }}
                                    </p>
                                </div>
                            </div>

                            <div
                                class="flex items-start gap-3 rounded-2xl border border-white/15 bg-white/10 p-3.5 backdrop-blur-md">
                                <div
                                    class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl border border-[#a3f69c]/30 bg-[#88d982]/25 text-[#a3f69c]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        aria-hidden="true">
                                        <path d="M6 3h12" />
                                        <path d="M6 8h12" />
                                        <path d="m6 13 8.5 8" />
                                        <path d="M6 13h3" />
                                        <path d="M9 13c6.667 0 6.667-10 0-10" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-white">{{ __('Mandi Daily Rate Sync') }}
                                    </div>
                                    <p class="mt-0.5 text-[11px] leading-relaxed text-emerald-200/80">
                                        {{ __('Bulk rate updates, weight pack calculation, and mandi stock ledger tracking.') }}
                                    </p>
                                </div>
                            </div>

                            <div
                                class="flex items-start gap-3 rounded-2xl border border-white/15 bg-white/10 p-3.5 backdrop-blur-md">
                                <div
                                    class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl border border-[#a3f69c]/30 bg-[#88d982]/25 text-[#a3f69c]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        aria-hidden="true">
                                        <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2" />
                                        <path d="M15 18H9" />
                                        <path
                                            d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14" />
                                        <circle cx="17" cy="18" r="2" />
                                        <circle cx="7" cy="18" r="2" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-white">
                                        {{ __('Live Rider & COD Settlement') }}
                                    </div>
                                    <p class="mt-0.5 text-[11px] leading-relaxed text-emerald-200/80">
                                        {{ __('Manual delivery boy allocation, crate verification, and daily cash reconciliation.') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Bottom Operational Pill --}}
                        <div
                            class="relative z-10 flex flex-wrap items-center justify-between gap-2 border-t border-white/15 pt-4 text-xs text-emerald-200/75">
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full bg-[#a3f69c] shadow-xs shadow-emerald-400"></span>
                                <span class="font-medium text-white">{{ __('Packhouse Operations Active') }}</span>
                            </div>
                            <span class="font-medium text-[#a3f69c]">{{ __('256-bit SSL') }}</span>
                        </div>
                    </div>

                    {{-- Right Column: Filament Auth Portal Form Slot (7/12) --}}
                    <div
                        class="flex flex-col justify-between bg-white p-6 dark:bg-gray-900 sm:p-10 md:col-span-7 lg:p-12">
                        <div>
                            <div
                                class="mb-4 flex items-center justify-between border-b border-[#f2f4ef] pb-3 dark:border-white/10">
                                <span
                                    class="text-xs font-semibold uppercase tracking-wider text-[#556158] dark:text-gray-400">
                                    {{ __('Admin Operations Access') }}
                                </span>
                                <span
                                    class="inline-flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-950/50 dark:text-emerald-300">
                                    {{ __('256-bit Secured') }}
                                </span>
                            </div>

                            <div class="balaji-auth-slot">
                                {{ $slot }}
                            </div>
                        </div>

                        <div class="mt-8 border-t border-[#f2f4ef] pt-5 dark:border-white/10">
                            <div
                                class="rounded-xl bg-[#f2f4ef]/75 px-3.5 py-2.5 text-xs text-[#556158] dark:bg-white/5 dark:text-gray-400">
                                {{ __('Protected administrative access for authorized packhouse and operations staff only.') }}
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>

        {{ FilamentView::renderHook(PanelsRenderHook::FOOTER, scopes: $renderHookScopes) }}

        {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_END, scopes: $renderHookScopes) }}

        {{-- Mini Footer matching Stitch --}}
        <footer
            class="w-full border-t border-[#e7e9e4]/80 bg-white/60 px-6 py-3 text-center text-xs text-[#556158] dark:border-white/10 dark:bg-gray-900/50 dark:text-gray-400">
            <span>{{ $siteName }} • {{ __('Fresh Produce Dispatch & Inventory Portal') }}</span>
        </footer>
    </div>
</x-filament-panels::layout.base>