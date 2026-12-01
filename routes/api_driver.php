<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\Driver\AuthController;
use App\Http\Controllers\Api\V1\Driver\CodSettlementController;
use App\Http\Controllers\Api\V1\Driver\OrderController;
use App\Http\Controllers\Api\V1\Driver\ProfileController;
use App\Http\Middleware\EnsureActiveDriver;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Driver (Delivery Boy) Android App API Routes (/api/v1/driver/...)
|--------------------------------------------------------------------------
*/

Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:driver-auth');
Route::post('/auth/forgot-password', [AuthController::class, 'forgotPassword'])->middleware('throttle:otp-request');
Route::post('/auth/verify-reset-otp', [AuthController::class, 'verifyResetOtp'])->middleware('throttle:otp-verify');
Route::post('/auth/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:otp-verify');
Route::post('/auth/refresh', [AuthController::class, 'refresh'])->middleware('throttle:jwt-refresh');

Route::middleware(['auth:driver_jwt', EnsureActiveDriver::class, 'throttle:api-auth'])->group(function (): void {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/logout-all', [AuthController::class, 'logoutAll']);

    Route::get('/me', [ProfileController::class, 'show']);
    Route::patch('/duty-status', [ProfileController::class, 'updateDutyStatus']);
    Route::post('/device-token', [ProfileController::class, 'updateDeviceToken']);

    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);
    Route::post('/orders/{order}/start-delivery', [OrderController::class, 'startDelivery']);
    Route::post('/orders/{order}/deliver', [OrderController::class, 'deliver']);
    Route::post('/orders/{order}/fail-delivery', [OrderController::class, 'failDelivery']);

    Route::get('/cod-summary', [CodSettlementController::class, 'summary']);
    Route::post('/cod-settlements/submit', [CodSettlementController::class, 'submit']);
});
