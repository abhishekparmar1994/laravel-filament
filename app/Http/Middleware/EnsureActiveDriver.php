<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\DeliveryBoy;
use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ensures the authenticated driver_jwt actor is an active DeliveryBoy account.
 */
class EnsureActiveDriver
{
    public function handle(Request $request, Closure $next): Response
    {
        $driver = Auth::guard('driver_jwt')->user();

        if (! $driver instanceof DeliveryBoy || ! $driver->is_active) {
            return ApiResponse::error('Driver account is inactive or unauthorized.', 403);
        }

        return $next($request);
    }
}
