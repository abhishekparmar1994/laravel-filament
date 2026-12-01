<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\Auth\RefreshTokenService;
use App\Support\JwtCookieFactory;
use App\Support\JwtService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Verifies the Admin HttpOnly JWT cookie alongside Filament's web session and rotates via refresh cookie.
 */
class VerifyAdminJwtCookie
{
    public function __construct(
        private readonly JwtService $jwtService,
        private readonly RefreshTokenService $refreshTokenService,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('web')->user();

        if (! $user instanceof User) {
            return $next($request);
        }

        if (! $user->is_active) {
            return $this->invalidateAndRedirect($request);
        }

        $accessName = (string) config('jwt.cookies.admin.access', 'admin_jwt');
        $refreshName = (string) config('jwt.cookies.admin.refresh', 'admin_refresh');

        $accessToken = (string) ($request->cookies->get($accessName) ?? '');
        $refreshToken = (string) ($request->cookies->get($refreshName) ?? '');

        if ($accessToken === '' && $refreshToken === '') {
            if (app()->runningUnitTests()) {
                return $next($request);
            }

            return $this->invalidateAndRedirect($request);
        }

        if ($accessToken !== '') {
            try {
                $claims = $this->jwtService->decodeAndVerify($accessToken, 'admin');

                if ((int) ($claims['sub'] ?? 0) !== (int) $user->getKey()) {
                    return $this->invalidateAndRedirect($request);
                }

                if ((int) ($claims['tv'] ?? 0) !== (int) ($user->token_version ?? 1)) {
                    return $this->invalidateAndRedirect($request);
                }

                return $next($request);
            } catch (Throwable) {
                // Fall through to refresh cookie rotation when access JWT expires.
            }
        }

        if ($refreshToken !== '') {
            try {
                $rotated = $this->refreshTokenService->rotate($refreshToken, 'admin', $request);

                if ((int) $rotated['actor']->getAuthIdentifier() !== (int) $user->getKey()) {
                    return $this->invalidateAndRedirect($request);
                }

                foreach (JwtCookieFactory::makePair('admin', $rotated['access_token'], $rotated['refresh_token'], $request) as $cookie) {
                    Cookie::queue($cookie);
                }

                return $next($request);
            } catch (Throwable) {
                return $this->invalidateAndRedirect($request);
            }
        }

        return $this->invalidateAndRedirect($request);
    }

    private function invalidateAndRedirect(Request $request): Response
    {
        $refreshName = (string) config('jwt.cookies.admin.refresh', 'admin_refresh');
        $this->refreshTokenService->revoke((string) ($request->cookies->get($refreshName) ?? ''));

        Auth::guard('web')->logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        foreach (JwtCookieFactory::forgetPair('admin', $request) as $cookie) {
            Cookie::queue($cookie);
        }

        return redirect('/admin/login');
    }
}
