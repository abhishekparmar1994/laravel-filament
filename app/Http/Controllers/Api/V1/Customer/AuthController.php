<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Customer\RequestOtpRequest;
use App\Http\Requests\Api\V1\Customer\VerifyOtpRequest;
use App\Http\Resources\Api\V1\Customer\CustomerResource;
use App\Models\Customer;
use App\Services\Auth\RefreshTokenService;
use App\Services\OtpService;
use App\Support\ApiResponse;
use App\Support\JwtCookieFactory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private readonly OtpService $otpService,
        private readonly RefreshTokenService $refreshTokens,
    ) {}

    public function requestOtp(RequestOtpRequest $request): JsonResponse
    {
        $mobile = $this->otpService->normalizeMobile((string) $request->validated('mobile'));
        $this->otpService->requestOtp($mobile, 'customer_login');

        return ApiResponse::ok([
            'mobile' => $mobile,
            'expires_in_seconds' => OtpService::EXPIRY_MINUTES * 60,
        ], 'OTP sent successfully.');
    }

    public function verifyOtp(VerifyOtpRequest $request): JsonResponse
    {
        $mobile = $this->otpService->normalizeMobile((string) $request->validated('mobile'));
        $otp = (string) $request->validated('otp');

        $this->otpService->verifyOtp($mobile, $otp, 'customer_login');

        $customer = Customer::query()->firstOrCreate(
            ['mobile' => $mobile],
            [
                'name' => trim((string) ($request->validated('name') ?? '')) ?: 'Customer '.substr($mobile, -4),
                'status' => 'active',
                'token_version' => 1,
            ],
        );

        if ($customer->isBlocked()) {
            return ApiResponse::error('Your account has been blocked.', 403);
        }

        $customer->forceFill(['last_login_at' => now()])->saveQuietly();
        $customer->load('addresses');

        $pair = $this->refreshTokens->issuePair($customer, 'customer', $request);

        $response = ApiResponse::ok([
            'role' => 'customer',
            'user' => new CustomerResource($customer),
            'token_expires_in' => $pair['expires_in'],
        ], 'Authenticated successfully.');

        foreach (JwtCookieFactory::makePair('customer', $pair['access_token'], $pair['refresh_token'], $request) as $cookie) {
            $response->withCookie($cookie);
        }

        return $response;
    }

    public function refresh(Request $request): JsonResponse
    {
        $cookieName = (string) config('jwt.cookies.customer.refresh', 'customer_refresh_token');
        $rawRefresh = (string) ($request->cookies->get($cookieName) ?? '');

        $rotated = $this->refreshTokens->rotate($rawRefresh, 'customer', $request);
        /** @var Customer $customer */
        $customer = $rotated['actor'];
        $customer->load('addresses');

        $response = ApiResponse::ok([
            'role' => 'customer',
            'user' => new CustomerResource($customer),
            'token_expires_in' => $rotated['expires_in'],
        ], 'Token refreshed.');

        foreach (JwtCookieFactory::makePair('customer', $rotated['access_token'], $rotated['refresh_token'], $request) as $cookie) {
            $response->withCookie($cookie);
        }

        return $response;
    }

    public function logout(Request $request): JsonResponse
    {
        $cookieName = (string) config('jwt.cookies.customer.refresh', 'customer_refresh_token');
        $this->refreshTokens->revoke((string) ($request->cookies->get($cookieName) ?? ''));

        $response = ApiResponse::ok(null, 'Logged out successfully.');

        foreach (JwtCookieFactory::forgetPair('customer', $request) as $cookie) {
            $response->withCookie($cookie);
        }

        return $response;
    }

    public function logoutAll(Request $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user('customer_jwt');
        $this->refreshTokens->revokeAllFor($customer);

        $response = ApiResponse::ok(null, 'Logged out from all devices.');

        foreach (JwtCookieFactory::forgetPair('customer', $request) as $cookie) {
            $response->withCookie($cookie);
        }

        return $response;
    }
}
