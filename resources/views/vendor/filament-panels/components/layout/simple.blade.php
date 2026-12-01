@props([
    'after' => null,
    'heading' => null,
    'subheading' => null,
])

@php
    use App\Models\Setting;
    use Filament\Livewire\SimpleUserMenu;
    use Filament\Support\Facades\FilamentView;
    use Filament\View\PanelsRenderHook;

    $livewire ??= null;
    $renderHookScopes = $livewire?->getRenderHookScopes();
    $siteName = (string) Setting::getValue('site_name', config('app.name', 'Balaji Enterprise'));
    $deliverySlot = (string) Setting::getValue('default_delivery_slot', '8:00 AM - 12:00 PM');
@endphp

<x-filament-panels::layout.base :livewire="$livewire">
    <div class="fi-simple-layout balaji-auth-layout min-h-dvh bg-[#f8faf5] text-[#191c1a] dark:bg-[#0b110c] dark:text-white">
        @if (($hasTopbar ?? true) && filament()->auth()->check())
            <a href="#fi-main-content" class="fi-skip-link fi-sr-only">
                {{ __('filament-panels::layout.skip_to_content.label') }}
            </a>
        @endif

        {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_START, scopes: $renderHookScopes) }}

        <div class="grid min-h-dvh w-full grid-cols-1 md:grid-cols-12">
            {{-- Left Brand Panel (Desktop) --}}
            <aside class="relative hidden flex-col justify-between overflow-hidden bg-[#0a3f13] bg-gradient-to-br from-[#083c11] via-[#104e19] to-[#062c0c] p-10 text-white md:col-span-5 md:flex lg:p-12">
                <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-emerald-400/15 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-24 -left-16 h-72 w-72 rounded-full bg-[#a3f69c]/10 blur-3xl"></div>

                {{-- Top Brand Lockup --}}
                <div class="relative z-10 flex items-center gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-white/20 bg-white/10 text-[#a3f69c] backdrop-blur-sm">
                        <svg width="20" height="20" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                        </svg>
                    </div>
                    <div>
                        <span class="block text-base font-bold tracking-tight text-white">{{ $siteName }}</span>
                        <span class="block text-xs text-emerald-200/80">{{ __('Admin Console') }}</span>
                    </div>
                </div>

                {{-- Center Editorial Headline & Concise Highlights --}}
                <div class="relative z-10 my-auto max-w-md space-y-6">
                    <div class="space-y-3">
                        <h2 class="text-3xl font-bold leading-tight tracking-tight text-white">
                            {{ __('Fresh Produce Operations, Simplified.') }}
                        </h2>
                        <p class="text-sm leading-relaxed text-emerald-100/80">
                            {{ __('Manage daily mandi rates, live produce inventory, dispatch routing, and COD settlements from one unified console.') }}
                        </p>
                    </div>

                    <ul class="space-y-3 text-sm text-emerald-50/90">
                        <li class="flex items-center gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#a3f69c]/20 text-[#a3f69c]">
                                <svg width="14" height="14" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12" /></svg>
                            </span>
                            <span>{{ __('Morning delivery window: :slot', ['slot' => $deliverySlot]) }}</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#a3f69c]/20 text-[#a3f69c]">
                                <svg width="14" height="14" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12" /></svg>
                            </span>
                            <span>{{ __('Daily bulk price updates & pack recalculation') }}</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#a3f69c]/20 text-[#a3f69c]">
                                <svg width="14" height="14" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12" /></svg>
                            </span>
                            <span>{{ __('Direct rider allocation & daily cash ledger') }}</span>
                        </li>
                    </ul>
                </div>

                {{-- Quiet Footer --}}
                <div class="relative z-10 flex items-center justify-between border-t border-white/15 pt-5 text-xs text-emerald-200/75">
                    <span>© {{ now()->year }} {{ $siteName }}</span>
                    <span>{{ __('Secured Admin Access') }}</span>
                </div>
            </aside>

            {{-- Right Authentication Form Workspace --}}
            <div class="flex flex-col justify-between px-4 py-6 sm:px-8 md:col-span-7 lg:px-12">
                {{-- Top Action Strip --}}
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-2.5 md:hidden">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-[#0d631b] to-[#2e7d32] text-white">
                            <svg width="18" height="18" class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                            </svg>
                        </div>
                        <span class="text-sm font-bold text-[#191c1a] dark:text-white">{{ $siteName }}</span>
                    </div>
                    <div class="ml-auto flex items-center gap-3">
                        @include('filament.components.locale-switcher')

                        @if (($hasTopbar ?? true) && filament()->auth()->check() && filament()->hasUserMenu())
                            @livewire(SimpleUserMenu::class)
                        @endif
                    </div>
                </div>

                {{-- Centered Auth Card --}}
                <main id="fi-main-content" tabindex="-1" class="fi-simple-main my-auto w-full py-8">
                    <div class="balaji-auth-card mx-auto w-full max-w-md rounded-2xl border border-[#e7e9e4] bg-white p-7 shadow-sm dark:border-white/10 dark:bg-gray-900 sm:p-9">
                        {{ $slot }}
                    </div>
                </main>

                <div class="text-center text-xs text-[#707a6c] dark:text-gray-400">
                    {{ $siteName }} • {{ __('Operations Management Portal') }}
                </div>
            </div>
        </div>

        {{ FilamentView::renderHook(PanelsRenderHook::FOOTER, scopes: $renderHookScopes) }}

        {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_END, scopes: $renderHookScopes) }}
    </div>
</x-filament-panels::layout.base>
