<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\Customer\AddressController;
use App\Http\Controllers\Api\V1\Customer\AuthController;
use App\Http\Controllers\Api\V1\Customer\CatalogueController;
use App\Http\Controllers\Api\V1\Customer\CouponController;
use App\Http\Controllers\Api\V1\Customer\OrderController;
use App\Http\Controllers\Api\V1\Customer\ProfileController;
use App\Http\Middleware\EnsureActiveCustomer;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Catalogue Routes (v1)
|--------------------------------------------------------------------------
*/
Route::middleware('throttle:api-public')->group(function (): void {
    Route::get('/categories', [CatalogueController::class, 'categories']);
    Route::get('/products', [CatalogueController::class, 'products']);
    Route::get('/products/{product}', [CatalogueController::class, 'showProduct']);
});

/*
|--------------------------------------------------------------------------
| Customer App API Routes (v1)
|--------------------------------------------------------------------------
*/
Route::prefix('customer')->group(function (): void {
    Route::prefix('auth')->group(function (): void {
        Route::post('/otp/request', [AuthController::class, 'requestOtp'])
            ->middleware('throttle:otp-request');
        Route::post('/otp/verify', [AuthController::class, 'verifyOtp'])
            ->middleware('throttle:otp-verify');
        Route::post('/refresh', [AuthController::class, 'refresh'])
            ->middleware('throttle:jwt-refresh');
    });

    Route::middleware(['auth:customer_jwt', EnsureActiveCustomer::class, 'throttle:api-auth'])->group(function (): void {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::post('/auth/logout-all', [AuthController::class, 'logoutAll']);

        Route::get('/me', [ProfileController::class, 'show']);
        Route::put('/me', [ProfileController::class, 'update']);
        Route::post('/device-token', [ProfileController::class, 'updateDeviceToken']);

        Route::get('/addresses', [AddressController::class, 'index']);
        Route::post('/addresses', [AddressController::class, 'store']);
        Route::put('/addresses/{address}', [AddressController::class, 'update']);
        Route::delete('/addresses/{address}', [AddressController::class, 'destroy']);
        Route::post('/addresses/{address}/default', [AddressController::class, 'setDefault']);

        Route::post('/coupons/validate', [CouponController::class, 'validateCode']);

        Route::get('/orders', [OrderController::class, 'index']);
        Route::post('/orders', [OrderController::class, 'store']);
        Route::get('/orders/{order}', [OrderController::class, 'show']);
        Route::post('/orders/{order}/verify-payment', [OrderController::class, 'verifyPayment']);
        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel']);
    });
});
