@php
    use App\Filament\Pages\ManageAppearance;
    use App\Filament\Pages\ManageSessions;
    use Filament\Facades\Filament;

    $summary = $this->getProfileSummary();
    $user = $summary['user'];
    $avatarUrl = $user?->getFilamentAvatarUrl();
    $mfaCount = $summary['mfaEnabledCount'];
@endphp

<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Profile Identity Overview Card --}}
        <div x-data="{ showAvatarModal: false }" class="rounded-xl border border-[#e7e9e4] bg-white p-6 shadow-xs dark:border-white/10 dark:bg-gray-900">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-4">
                    @if ($avatarUrl)
                        <button
                            type="button"
                            x-on:click="showAvatarModal = true"
                            class="group relative shrink-0 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary-500"
                            title="{{ __('Profile Photo') }}"
                        >
                            <img
                                src="{{ $avatarUrl }}"
                                alt="{{ $user?->name }}"
                                class="h-16 w-16 rounded-2xl object-cover ring-2 ring-[#2e7d32]/25 shadow-sm transition group-hover:opacity-90"
                            />
                        </button>
                    @else
                        <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#0d631b] to-[#2e7d32] text-xl font-bold text-white shadow-sm">
                            {{ $summary['initials'] }}
                        </div>
                    @endif
                    <div class="min-w-0 space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="truncate text-lg font-bold text-[#191c1a] dark:text-white">
                                {{ $user?->name ?? __('Administrator') }}
                            </h2>
                            @foreach ($summary['roles'] as $roleName)
                                <x-filament::badge color="success" size="sm">
                                    {{ $roleName }}
                                </x-filament::badge>
                            @endforeach
                        </div>
                        <p class="truncate text-sm text-[#556158] dark:text-gray-400">
                            {{ $user?->email ?? '-' }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    {{-- Disabled for now per user request: Two-factor authentication (2FA) badge.
                    <div class="rounded-lg border border-[#e7e9e4] bg-[#f8faf5] px-3 py-2 text-xs dark:border-white/10 dark:bg-white/5">
                        <span class="block text-[11px] font-medium text-[#707a6c] dark:text-gray-400">{{ __('Two-Factor Auth') }}</span>
                        <span @class([
                            'font-semibold',
                            'text-[#0d631b] dark:text-emerald-400' => $mfaCount > 0,
                            'text-amber-700 dark:text-amber-400' => $mfaCount === 0,
                        ])>
                            {{ $mfaCount > 0 ? __('Enabled') : __('Not Configured') }}
                        </span>
                    </div>
                    --}}

                    <div class="rounded-lg border border-[#e7e9e4] bg-[#f8faf5] px-3 py-2 text-xs dark:border-white/10 dark:bg-white/5">
                        <span class="block text-[11px] font-medium text-[#707a6c] dark:text-gray-400">{{ __('Language') }}</span>
                        <span class="font-semibold text-[#191c1a] dark:text-white">{{ $summary['localeLabel'] }}</span>
                    </div>
                </div>
            </div>

            @if ($avatarUrl)
                {{-- Read-only image preview popup (no edit/crop tools) --}}
                <div
                    x-show="showAvatarModal"
                    x-cloak
                    x-on:keydown.escape.window="showAvatarModal = false"
                    x-on:click.self="showAvatarModal = false"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-gray-950/70 p-4 backdrop-blur-xs"
                >
                    <div class="relative max-w-md overflow-hidden rounded-2xl border border-gray-200 bg-white p-3 shadow-2xl dark:border-white/10 dark:bg-gray-900">
                        <button
                            type="button"
                            x-on:click="showAvatarModal = false"
                            class="absolute right-4 top-4 rounded-full bg-gray-900/75 px-2.5 py-1 text-xs font-semibold text-white hover:bg-gray-900"
                        >
                            ×
                        </button>
                        <img
                            src="{{ $avatarUrl }}"
                            alt="{{ $user?->name }}"
                            class="max-h-[75vh] w-full rounded-xl object-contain"
                        />
                    </div>
                </div>
            @endif
        </div>

        {{-- 2-Column Main Profile Workspace --}}
        <div class="grid gap-6 lg:grid-cols-12">
            <div class="space-y-6 lg:col-span-8">
                {{ $this->content }}
            </div>

            <div class="space-y-6 lg:col-span-4">
                {{-- Account Metadata Card --}}
                <div class="rounded-xl border border-[#e7e9e4] bg-white p-5 shadow-xs dark:border-white/10 dark:bg-gray-900">
                    <h3 class="mb-4 text-sm font-semibold text-[#191c1a] dark:text-white">
                        {{ __('Account Details') }}
                    </h3>

                    <dl class="space-y-3 text-xs">
                        <div class="flex items-center justify-between gap-3 border-b border-[#f2f4ef] pb-2.5 dark:border-white/10">
                            <dt class="text-[#707a6c] dark:text-gray-400">{{ __('Account Status') }}</dt>
                            <dd>
                                <x-filament::badge :color="($user?->is_active ?? false) ? 'success' : 'danger'" size="sm">
                                    {{ ($user?->is_active ?? false) ? __('Active') : __('Inactive') }}
                                </x-filament::badge>
                            </dd>
                        </div>

                        <div class="flex items-center justify-between gap-3 border-b border-[#f2f4ef] pb-2.5 dark:border-white/10">
                            <dt class="text-[#707a6c] dark:text-gray-400">{{ __('Email Status') }}</dt>
                            <dd>
                                <x-filament::badge :color="$user?->email_verified_at ? 'success' : 'warning'" size="sm">
                                    {{ $user?->email_verified_at ? __('Verified') : __('Unverified') }}
                                </x-filament::badge>
                            </dd>
                        </div>

                        <div class="flex items-center justify-between gap-3 border-b border-[#f2f4ef] pb-2.5 dark:border-white/10">
                            <dt class="text-[#707a6c] dark:text-gray-400">{{ __('Last Login') }}</dt>
                            <dd class="font-medium text-[#191c1a] dark:text-white">
                                {{ $user?->last_login_at?->diffForHumans() ?? __('Just now') }}
                            </dd>
                        </div>

                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-[#707a6c] dark:text-gray-400">{{ __('Member Since') }}</dt>
                            <dd class="font-medium text-[#191c1a] dark:text-white">
                                {{ $user?->created_at?->format('d M Y') ?? '-' }}
                            </dd>
                        </div>
                    </dl>
                </div>

                {{-- Quick Navigation Card --}}
                <div class="rounded-xl border border-[#e7e9e4] bg-white p-5 shadow-xs dark:border-white/10 dark:bg-gray-900">
                    <h3 class="mb-3 text-sm font-semibold text-[#191c1a] dark:text-white">
                        {{ __('Quick Links') }}
                    </h3>

                    <div class="space-y-2 text-xs font-medium">
                        <a href="{{ Filament::getUrl() }}" class="flex items-center justify-between rounded-lg border border-[#e7e9e4] px-3 py-2.5 text-[#191c1a] transition hover:bg-[#f8faf5] dark:border-white/10 dark:text-gray-200 dark:hover:bg-white/5">
                            <span>{{ __('Return to Dashboard') }}</span>
                            <span class="text-[#2e7d32] dark:text-emerald-400">→</span>
                        </a>

                        @if (ManageAppearance::canAccess())
                            <a href="{{ ManageAppearance::getUrl() }}" class="flex items-center justify-between rounded-lg border border-[#e7e9e4] px-3 py-2.5 text-[#191c1a] transition hover:bg-[#f8faf5] dark:border-white/10 dark:text-gray-200 dark:hover:bg-white/5">
                                <span>{{ __('Theme & Appearance') }}</span>
                                <span class="text-[#2e7d32] dark:text-emerald-400">→</span>
                            </a>
                        @endif

                        @if (ManageSessions::canAccess())
                            <a href="{{ ManageSessions::getUrl() }}" class="flex items-center justify-between rounded-lg border border-[#e7e9e4] px-3 py-2.5 text-[#191c1a] transition hover:bg-[#f8faf5] dark:border-white/10 dark:text-gray-200 dark:hover:bg-white/5">
                                <span>{{ __('Active Sessions') }}</span>
                                <span class="text-[#2e7d32] dark:text-emerald-400">→</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
