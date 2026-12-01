<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\Customer;
use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ensures the authenticated customer_jwt actor is an active (non-blocked) Customer.
 */
class EnsureActiveCustomer
{
    public function handle(Request $request, Closure $next): Response
    {
        $customer = Auth::guard('customer_jwt')->user();

        if (! $customer instanceof Customer || $customer->isBlocked()) {
            return ApiResponse::error('Customer account is blocked or unauthorized.', 403);
        }

        return $next($request);
    }
}
