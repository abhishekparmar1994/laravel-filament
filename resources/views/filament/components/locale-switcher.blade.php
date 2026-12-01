@php
    $currentLocale = app()->getLocale();
    $locales = [
        'en' => 'EN',
        'hi' => 'हिं',
        'gu' => 'ગુજ',
    ];
    $labels = [
        'en' => 'English',
        'hi' => 'हिन्दी (Hindi)',
        'gu' => 'ગુજરાતી (Gujarati)',
    ];
@endphp

<div class="me-2 inline-flex items-center rounded-lg border border-gray-200 bg-gray-50/90 p-0.5 dark:border-white/10 dark:bg-white/5" role="group" aria-label="{{ __('Language') }}">
    @foreach ($locales as $code => $shortLabel)
        <form method="POST" action="{{ route('admin.locale.update') }}" class="inline">
            @csrf
            <input type="hidden" name="locale" value="{{ $code }}" />
            <button
                type="submit"
                title="{{ $labels[$code] }}"
                @class([
                    'rounded-md px-2 py-1 text-xs font-semibold transition',
                    'bg-primary-600 text-white shadow-2xs' => $currentLocale === $code,
                    'text-gray-600 hover:bg-white hover:text-gray-900 dark:text-gray-300 dark:hover:bg-white/10 dark:hover:text-white' => $currentLocale !== $code,
                ])
            >
                {{ $shortLabel }}
            </button>
        </form>
    @endforeach
</div>
