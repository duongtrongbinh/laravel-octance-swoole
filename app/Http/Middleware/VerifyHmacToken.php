<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifyHmacToken
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $secret = config('app.shared_secret');

        $imageToken = $request->route('imageToken');
        $token      = $request->query('token');

        if (!$token || !$imageToken) {
            return response()->json(['error' => 'Invalid request'], 403);
        }

        $expectedToken = hash_hmac('sha256', $imageToken, $secret);

        if (!hash_equals($expectedToken, $token)) {
            return response()->json(['error' => 'Invalid token'], 403);
        }

        return $next($request);
    }
}
