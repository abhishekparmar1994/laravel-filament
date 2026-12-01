<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\Shared\AppConfigController;
use App\Http\Controllers\Api\V1\Shared\RazorpayWebhookController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::middleware('throttle:api-public')->group(function (): void {
        Route::get('/app/config', [AppConfigController::class, 'show']);
    });

    Route::post('/webhooks/razorpay', [RazorpayWebhookController::class, 'handle'])
        ->middleware('throttle:webhooks');
});
