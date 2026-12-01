<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Customer\ValidateCouponRequest;
use App\Models\Customer;
use App\Services\OrderPricingService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class CouponController extends Controller
{
    public function __construct(
        private readonly OrderPricingService $pricing,
    ) {}

    public function validateCode(ValidateCouponRequest $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user('customer_jwt');
        $validated = $request->validated();

        $result = $this->pricing->validateCoupon(
            code: (string) $validated['code'],
            customer: $customer,
            subtotal: (float) $validated['subtotal'],
        );

        return ApiResponse::ok([
            'code' => $result['coupon']->code,
            'title' => $result['coupon']->title,
            'discount_type' => $result['coupon']->discount_type,
            'discount_amount' => $result['discount_amount'],
        ], 'Coupon applied.');
    }
}
