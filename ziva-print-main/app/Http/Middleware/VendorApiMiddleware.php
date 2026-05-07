<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VendorApiMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $vendor = $request->user();

        if (!$vendor || !($vendor instanceof \App\Models\Vendor)) {
            return response()->json([
                'message' => 'Unauthenticated vendor.',
            ], 401);
        }

        if (!$vendor->is_active) {
            return response()->json([
                'message' => 'Vendor account is inactive.',
            ], 403);
        }

        if ($vendor->approval_status !== 'approved') {
            return response()->json([
                'message' => 'Vendor account is not approved.',
            ], 403);
        }

        return $next($request);
    }
}