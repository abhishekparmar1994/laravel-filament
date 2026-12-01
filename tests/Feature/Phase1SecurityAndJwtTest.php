<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\VerifyAdminJwtCookie;
use App\Models\ActivityLog;
use App\Models\RefreshToken;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Services\Auth\RefreshTokenService;
use App\Support\CsvSanitizer;
use App\Support\JwtService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class Phase1SecurityAndJwtTest extends TestCase
{
    use RefreshDatabase;

    public function test_jwt_service_issues_verifies_and_enforces_audience_and_signature(): void
    {
        $user = User::factory()->create();
        $jwtService = app(JwtService::class);

        $issued = $jwtService->issueAccessToken($user, 'driver', 1);
        $claims = $jwtService->decodeAndVerify($issued['token'], 'driver');

        $this->assertSame((string) $user->id, $claims['sub']);
        $this->assertSame('driver', $claims['aud']);
        $this->assertSame(1, $claims['tv']);

        $this->expectException(\RuntimeException::class);
        $jwtService->decodeAndVerify($issued['token'], 'customer');
    }

    public function test_jwt_service_rejects_tampered_tokens(): void
    {
        $user = User::factory()->create();
        $jwtService = app(JwtService::class);

        $issued = $jwtService->issueAccessToken($user, 'admin', 1);
        $parts = explode('.', $issued['token']);
        $tampered = $parts[0].'.'.$parts[1].'.tamperedSignature';

        $this->expectException(\RuntimeException::class);
        $jwtService->decodeAndVerify($tampered, 'admin');
    }

    public function test_refresh_token_rotation_and_reuse_detection_revokes_family(): void
    {
        $user = User::factory()->create();
        $service = app(RefreshTokenService::class);

        $pair = $service->issuePair($user, 'admin');
        $rotated = $service->rotate($pair['refresh_token'], 'admin');

        $this->assertNotSame($pair['refresh_token'], $rotated['refresh_token']);
        $this->assertSame($user->id, $rotated['actor']->getAuthIdentifier());

        // Re-presenting the old refresh token must revoke the whole family.
        try {
            $service->rotate($pair['refresh_token'], 'admin');
            $this->fail('Expected AuthenticationException on refresh token reuse.');
        } catch (AuthenticationException $e) {
            $this->assertStringContainsString('reuse', strtolower($e->getMessage()));
        }

        $activeTokensCount = RefreshToken::query()
            ->where('tokenable_type', User::class)
            ->where('tokenable_id', $user->id)
            ->whereNull('revoked_at')
            ->count();

        $this->assertSame(0, $activeTokensCount);
    }

    public function test_revoke_all_increments_token_version_and_invalidates_admin_jwt_cookie(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $role = Role::where('slug', 'super-admin')->firstOrFail();
        $admin = User::factory()->create();
        $admin->roles()->attach($role);

        $service = app(RefreshTokenService::class);
        $pair = $service->issuePair($admin, 'admin');

        $service->revokeAllFor($admin);
        $admin->refresh();

        $this->assertSame(2, $admin->token_version);

        Auth::guard('web')->login($admin);

        $request = Request::create('/admin', 'GET', cookies: [
            'admin_jwt' => $pair['access_token'],
            'admin_refresh' => $pair['refresh_token'],
        ]);

        $response = app(VerifyAdminJwtCookie::class)->handle(
            $request,
            fn (): Response => response('ok'),
        );

        $this->assertSame(302, $response->getStatusCode());
        $this->assertFalse(Auth::guard('web')->check());
    }

    public function test_login_and_logout_events_manage_admin_httponly_cookies(): void
    {
        $admin = User::factory()->create();

        event(new Login('web', $admin, false));

        $queuedCookies = collect(Cookie::getQueuedCookies())->keyBy->getName();

        $this->assertTrue($queuedCookies->has('admin_jwt'));
        $this->assertTrue($queuedCookies->has('admin_refresh'));
        $this->assertTrue($queuedCookies->get('admin_jwt')->isHttpOnly());
        $this->assertTrue($queuedCookies->get('admin_refresh')->isHttpOnly());

        event(new Logout('web', $admin));

        $afterLogout = collect(Cookie::getQueuedCookies())->keyBy->getName();
        $this->assertSame('', $afterLogout->get('admin_jwt')->getValue());
        $this->assertSame('', $afterLogout->get('admin_refresh')->getValue());
    }

    public function test_security_headers_enforce_api_and_admin_csp_and_csv_sanitizer_neutralizes_formulas(): void
    {
        $middleware = new SecurityHeaders;

        $apiResponse = $middleware->handle(Request::create('/api/v1/products'), fn (): Response => response('ok'));
        $this->assertSame("default-src 'none'; frame-ancestors 'none'", $apiResponse->headers->get('Content-Security-Policy'));
        $this->assertSame('nosniff', $apiResponse->headers->get('X-Content-Type-Options'));

        $adminResponse = $middleware->handle(Request::create('/admin'), fn (): Response => response('ok'));
        $this->assertStringContainsString("frame-ancestors 'self'", (string) $adminResponse->headers->get('Content-Security-Policy'));
        $this->assertStringContainsString("worker-src 'self' blob:", (string) $adminResponse->headers->get('Content-Security-Policy'));

        $this->assertSame("'=CMD()", CsvSanitizer::cell('=CMD()'));
        $this->assertSame("'+1+1", CsvSanitizer::cell('+1+1'));
        $this->assertSame("'-2+3", CsvSanitizer::cell('-2+3'));
        $this->assertSame("'@SUM(A1)", CsvSanitizer::cell('@SUM(A1)'));
        $this->assertSame('Tomato Hybrid', CsvSanitizer::cell('Tomato Hybrid'));
    }

    public function test_activity_log_redacts_mfa_secrets_and_seeder_creates_business_roles_and_settings(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $this->assertDatabaseHas('roles', ['slug' => 'super-admin']);
        $this->assertDatabaseHas('roles', ['slug' => 'admin']);
        $this->assertDatabaseHas('roles', ['slug' => 'customer']);
        $this->assertDatabaseHas('roles', ['slug' => 'deliveryman']);
        $this->assertDatabaseHas('permissions', ['slug' => 'daily_prices.update']);
        $this->assertDatabaseHas('permissions', ['slug' => 'cash_settlements.verify']);
        $this->assertSame('Balaji Enterprise', Setting::getValue('site_name'));
        $this->assertSame('8:00 AM - 12:00 PM', Setting::getValue('default_delivery_slot'));

        $this->assertNotNull(RateLimiter::limiter('otp-request'));
        $this->assertNotNull(RateLimiter::limiter('driver-auth'));
        $this->assertNotNull(RateLimiter::limiter('webhooks'));

        $target = User::factory()->create([
            'app_authentication_secret' => 'SUPER_SECRET_TOTP_SEED',
        ]);

        $log = ActivityLog::query()
            ->where('subject_type', User::class)
            ->where('subject_id', $target->id)
            ->where('event', 'created')
            ->firstOrFail();

        $this->assertArrayNotHasKey('app_authentication_secret', $log->properties['attributes'] ?? []);
        $this->assertArrayNotHasKey('app_authentication_recovery_codes', $log->properties['attributes'] ?? []);
    }
}
