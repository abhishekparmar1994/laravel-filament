<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Driver;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Driver\LoginRequest;
use App\Http\Resources\Api\V1\Driver\DriverResource;
use App\Models\DeliveryBoy;
use App\Services\Auth\RefreshTokenService;
use App\Services\OtpService;
use App\Support\ApiResponse;
use App\Support\JwtCookieFactory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(
        private readonly RefreshTokenService $refreshTokens,
        private readonly OtpService $otpService,
    ) {}

    public function login(LoginRequest $request): JsonResponse
    {
        $mobile = $this->otpService->normalizeMobile((string) $request->validated('mobile'));
        $password = (string) $request->validated('password');

        $driver = DeliveryBoy::query()->where('mobile', $mobile)->first();

        if (! $driver instanceof DeliveryBoy || ! Hash::check($password, $driver->password)) {
            return ApiResponse::error('Invalid mobile number or password.', 401);
        }

        if (! $driver->is_active) {
            return ApiResponse::error('Your driver account has been deactivated.', 403);
        }

        $driver->forceFill(['last_login_at' => now()])->saveQuietly();
        $pair = $this->refreshTokens->issuePair($driver, 'driver', $request);

        $response = ApiResponse::ok([
            'role' => 'driver',
            'user' => new DriverResource($driver),
            'token_expires_in' => $pair['expires_in'],
        ], 'Authenticated successfully.');

        foreach (JwtCookieFactory::makePair('driver', $pair['access_token'], $pair['refresh_token'], $request) as $cookie) {
            $response->withCookie($cookie);
        }

        return $response;
    }

    public function refresh(Request $request): JsonResponse
    {
        $cookieName = (string) config('jwt.cookies.driver.refresh', 'driver_refresh_token');
        $rawRefresh = (string) ($request->cookies->get($cookieName) ?? '');

        $rotated = $this->refreshTokens->rotate($rawRefresh, 'driver', $request);
        /** @var DeliveryBoy $driver */
        $driver = $rotated['actor'];

        $response = ApiResponse::ok([
            'role' => 'driver',
            'user' => new DriverResource($driver),
            'token_expires_in' => $rotated['expires_in'],
        ], 'Token refreshed.');

        foreach (JwtCookieFactory::makePair('driver', $rotated['access_token'], $rotated['refresh_token'], $request) as $cookie) {
            $response->withCookie($cookie);
        }

        return $response;
    }

    public function logout(Request $request): JsonResponse
    {
        $cookieName = (string) config('jwt.cookies.driver.refresh', 'driver_refresh_token');
        $this->refreshTokens->revoke((string) ($request->cookies->get($cookieName) ?? ''));

        $response = ApiResponse::ok(null, 'Logged out successfully.');

        foreach (JwtCookieFactory::forgetPair('driver', $request) as $cookie) {
            $response->withCookie($cookie);
        }

        return $response;
    }

    public function logoutAll(Request $request): JsonResponse
    {
        /** @var DeliveryBoy $driver */
        $driver = $request->user('driver_jwt');
        $this->refreshTokens->revokeAllFor($driver);

        $response = ApiResponse::ok(null, 'Logged out from all devices.');

        foreach (JwtCookieFactory::forgetPair('driver', $request) as $cookie) {
            $response->withCookie($cookie);
        }

        return $response;
    }
}
