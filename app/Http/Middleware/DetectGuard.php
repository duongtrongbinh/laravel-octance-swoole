<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class DetectGuard
{
    public function handle($request, Closure $next)
    {
        if (Auth::guard('api')->check()) {
            Auth::shouldUse('api');
        }
        elseif (Auth::guard('client')->check()) {
            Auth::shouldUse('client');
        }
        else {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        return $next($request);
    }
}
