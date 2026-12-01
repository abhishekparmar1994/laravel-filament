<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Filament\Navigation\NavigationManager;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

class ApplyUserLocale
{
    /**
     * @var array<int, string>
     */
    public const SUPPORTED_LOCALES = ['en', 'hi', 'gu', 'es', 'fr'];

    /**
     * Primary user-facing languages shown in selectors.
     *
     * @var array<string, string>
     */
    public const PRIMARY_LOCALES = [
        'en' => 'English',
        'hi' => 'हिन्दी',
        'gu' => 'ગુજરાતી',
    ];

    /**
     * Apply the authenticated user's preferred locale for the request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $sessionLocale = $request->hasSession() ? $request->session()->get('locale') : null;
        $cookieLocale = $request->cookie('app_locale');

        $candidate = ($user instanceof User && in_array($user->locale, self::SUPPORTED_LOCALES, true))
            ? $user->locale
            : (is_string($sessionLocale) && in_array($sessionLocale, self::SUPPORTED_LOCALES, true)
                ? $sessionLocale
                : (is_string($cookieLocale) && in_array($cookieLocale, self::SUPPORTED_LOCALES, true)
                    ? $cookieLocale
                    : null));

        if (is_string($candidate)) {
            app()->setLocale($candidate);
            Carbon::setLocale($candidate);
            app()->forgetInstance(NavigationManager::class);
        }

        return $next($request);
    }
}
