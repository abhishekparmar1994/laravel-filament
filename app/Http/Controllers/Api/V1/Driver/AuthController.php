<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Driver;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Driver\ForgotPasswordRequest;
use App\Http\Requests\Api\V1\Driver\LoginRequest;
use App\Http\Requests\Api\V1\Driver\ResetPasswordRequest;
use App\Http\Requests\Api\V1\Driver\VerifyResetOtpRequest;
use App\Http\Resources\Api\V1\Driver\DriverResource;
use App\Models\DeliveryBoy;
use App\Services\Auth\RefreshTokenService;
use App\Services\OtpService;
use App\Support\ApiResponse;
use App\Support\JwtCookieFactory;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use JsonException;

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

    /**
     * Send a 4-digit verification OTP to an active driver's registered mobile number.
     */
    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        $mobile = $this->otpService->normalizeMobile((string) $request->validated('mobile'));
        $driver = DeliveryBoy::query()->where('mobile', $mobile)->first();

        if (! $driver instanceof DeliveryBoy) {
            return ApiResponse::error('No delivery partner account found for this mobile number.', 404);
        }

        if (! $driver->is_active) {
            return ApiResponse::error('Your driver account has been deactivated.', 403);
        }

        $this->otpService->requestOtp($mobile, 'driver_password_reset', 4);

        return ApiResponse::ok([
            'mobile' => $mobile,
            'otp_length' => 4,
            'expires_in_seconds' => OtpService::EXPIRY_MINUTES * 60,
        ], 'Password reset OTP sent successfully.');
    }

    /**
     * Verify the 4-digit reset OTP and issue a short-lived single-use reset token.
     */
    public function verifyResetOtp(VerifyResetOtpRequest $request): JsonResponse
    {
        $mobile = $this->otpService->normalizeMobile((string) $request->validated('mobile'));
        $otp = (string) $request->validated('otp');

        $driver = DeliveryBoy::query()->where('mobile', $mobile)->first();

        if (! $driver instanceof DeliveryBoy || ! $driver->is_active) {
            return ApiResponse::error('Active delivery partner account not found.', 403);
        }

        $this->otpService->verifyOtp($mobile, $otp, 'driver_password_reset');

        $ttlSeconds = 600;
        $resetToken = Crypt::encryptString(json_encode([
            'driver_id' => $driver->id,
            'mobile' => $mobile,
            'pwd_fp' => hash('sha256', (string) $driver->password),
            'exp' => now()->addSeconds($ttlSeconds)->timestamp,
        ], JSON_THROW_ON_ERROR));

        return ApiResponse::ok([
            'mobile' => $mobile,
            'reset_token' => $resetToken,
            'expires_in_seconds' => $ttlSeconds,
        ], 'OTP verified. You may now set a new password.');
    }

    /**
     * Update the driver password using a valid reset token and revoke all active sessions.
     */
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $mobile = $this->otpService->normalizeMobile((string) $request->validated('mobile'));
        $payload = $this->decodeResetToken((string) $request->validated('reset_token'));

        if ($payload === null || ($payload['mobile'] ?? '') !== $mobile || (int) ($payload['exp'] ?? 0) < now()->timestamp) {
            return ApiResponse::error('Invalid or expired password reset token.', 422);
        }

        $driver = DeliveryBoy::query()
            ->whereKey((int) ($payload['driver_id'] ?? 0))
            ->where('mobile', $mobile)
            ->first();

        if (! $driver instanceof DeliveryBoy || ! $driver->is_active) {
            return ApiResponse::error('Active delivery partner account not found.', 403);
        }

        if (! hash_equals((string) ($payload['pwd_fp'] ?? ''), hash('sha256', (string) $driver->password))) {
            return ApiResponse::error('This password reset token has already been used.', 422);
        }

        $driver->forceFill([
            'password' => Hash::make((string) $request->validated('password')),
        ])->save();

        $this->refreshTokens->revokeAllFor($driver);

        return ApiResponse::ok([
            'mobile' => $mobile,
        ], 'Password updated successfully. Please sign in with your new password.');
    }

    /**
     * @return array<string, mixed>|null
     */
    private function decodeResetToken(string $token): ?array
    {
        try {
            $decoded = json_decode(Crypt::decryptString($token), true, 16, JSON_THROW_ON_ERROR);

            return is_array($decoded) ? $decoded : null;
        } catch (DecryptException|JsonException) {
            return null;
        }
    }
}
