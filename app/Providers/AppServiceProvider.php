<?php

declare(strict_types=1);

namespace App\Providers;

use App\Auth\JwtGuard;
use App\Models\User;
use App\Services\Auth\RefreshTokenService;
use App\Support\ImpersonationManager;
use App\Support\JwtCookieFactory;
use App\Support\JwtService;
use App\Support\SystemNotifier;
use Filament\Tables\Table;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (app()->isProduction()) {
            URL::forceScheme('https');
        }

        $this->registerJwtGuard();
        $this->configureRateLimiters();
        $this->registerAuthorizationGate();
        $this->registerAuthEventListeners();
        $this->configureFilamentTables();
    }

    private function configureFilamentTables(): void
    {
        Table::configureUsing(function (Table $table): void {
            $table
                ->defaultPaginationPageOption(10)
                ->paginationPageOptions([10, 25, 50, 100]);
        });
    }

    private function registerJwtGuard(): void
    {
        Auth::extend('jwt', function (Application $app, string $name, array $config): JwtGuard {
            $provider = Auth::createUserProvider($config['provider'] ?? null);

            if ($provider === null) {
                throw new \InvalidArgumentException("Auth provider not configured for JWT guard [{$name}].");
            }

            $audience = (string) ($config['audience'] ?? $name);

            $guard = new JwtGuard(
                provider: $provider,
                request: $app['request'],
                jwtService: $app->make(JwtService::class),
                audience: $audience,
            );

            $app->refresh('request', $guard, 'setRequest');

            return $guard;
        });
    }

    private function configureRateLimiters(): void
    {
        RateLimiter::for('admin-auth', function (Request $request): Limit {
            $email = strtolower((string) $request->input('email', ''));

            return Limit::perMinute(5)->by($request->ip().'|'.$email);
        });

        RateLimiter::for('driver-auth', function (Request $request): Limit {
            $mobile = preg_replace('/\D+/', '', (string) $request->input('mobile', ''));

            return Limit::perMinute(5)->by($request->ip().'|'.$mobile);
        });

        RateLimiter::for('otp-request', function (Request $request): array {
            $mobile = preg_replace('/\D+/', '', (string) $request->input('mobile', ''));

            return [
                Limit::perMinutes(10, 3)->by('otp-mobile:'.$mobile),
                Limit::perHour(10)->by('otp-ip:'.$request->ip()),
            ];
        });

        RateLimiter::for('otp-verify', function (Request $request): Limit {
            $mobile = preg_replace('/\D+/', '', (string) $request->input('mobile', ''));

            return Limit::perMinute(5)->by($request->ip().'|'.$mobile);
        });

        RateLimiter::for('jwt-refresh', function (Request $request): Limit {
            return Limit::perMinute(10)->by((string) $request->ip());
        });

        RateLimiter::for('api-public', function (Request $request): Limit {
            return Limit::perMinute(60)->by((string) $request->ip());
        });

        RateLimiter::for('api-auth', function (Request $request): Limit {
            $actor = $request->user();
            $key = $actor !== null ? $actor::class.':'.$actor->getAuthIdentifier() : (string) $request->ip();

            return Limit::perMinute(120)->by($key);
        });

        RateLimiter::for('webhooks', function (Request $request): Limit {
            return Limit::perMinute(120)->by((string) $request->ip());
        });
    }

    private function registerAuthorizationGate(): void
    {
        // Allow direct Gate/Blade @can('permission.slug') checks while letting model policies enforce safety guards.
        Gate::before(function (User $user, string $ability, array $arguments = []): ?bool {
            if ($arguments === [] && $user->hasPermission($ability)) {
                return true;
            }

            return null;
        });
    }

    private function registerAuthEventListeners(): void
    {
        Event::listen(Login::class, function (Login $event): void {
            if (! ($event->user instanceof User)) {
                return;
            }

            $event->user->forceFill(['last_login_at' => now()])->saveQuietly();

            if ($event->guard === 'web' && Schema::hasTable('refresh_tokens')) {
                $request = request();
                $pair = app(RefreshTokenService::class)->issuePair($event->user, 'admin', $request);

                foreach (JwtCookieFactory::makePair('admin', $pair['access_token'], $pair['refresh_token'], $request) as $cookie) {
                    Cookie::queue($cookie);
                }
            }

            if (! ImpersonationManager::isImpersonating()) {
                $ip = request()?->ip() ?? 'unknown IP';

                SystemNotifier::notifyUser(
                    $event->user,
                    'New Sign-In Recorded',
                    "Signed in from {$ip}.",
                    'info',
                );
            }
        });

        Event::listen(Logout::class, function (Logout $event): void {
            if ($event->guard !== 'web') {
                return;
            }

            $request = request();
            $refreshName = (string) config('jwt.cookies.admin.refresh', 'admin_refresh');
            $rawRefresh = $request?->cookies->get($refreshName);

            app(RefreshTokenService::class)->revoke(is_string($rawRefresh) ? $rawRefresh : null);

            foreach (JwtCookieFactory::forgetPair('admin', $request) as $cookie) {
                Cookie::queue($cookie);
            }
        });
    }
}
