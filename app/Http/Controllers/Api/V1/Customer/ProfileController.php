<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Customer\UpdateDeviceTokenRequest;
use App\Http\Requests\Api\V1\Customer\UpdateProfileRequest;
use App\Http\Resources\Api\V1\Customer\CustomerResource;
use App\Models\Customer;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user('customer_jwt');
        $customer->load('addresses.area');

        return ApiResponse::ok([
            'role' => 'customer',
            'user' => new CustomerResource($customer),
        ]);
    }

    public function update(UpdateProfileRequest $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user('customer_jwt');
        $customer->forceFill($request->validated())->save();
        $customer->load('addresses.area');

        return ApiResponse::ok([
            'role' => 'customer',
            'user' => new CustomerResource($customer),
        ], 'Profile updated.');
    }

    public function updateDeviceToken(UpdateDeviceTokenRequest $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user('customer_jwt');
        $customer->forceFill(['fcm_token' => (string) $request->validated('fcm_token')])->save();

        return ApiResponse::ok(null, 'Device token updated.');
    }
}
