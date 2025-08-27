<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Auth\AuthenticationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class Authorization
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user) {
            throw new AuthenticationException('Unauthenticated');
        }

        $allowedActions = $this->getUserActions($user);

        $routeName = $request->route() ? $request->route()->getName() : null;
        $route = Permission::where('route_name', $routeName)->orWhere('name', $routeName)->first();

        if (!in_array($routeName, $allowedActions)) {
            Log::info('Unauthorized access for ' . $user->name . ' at ' . ($route->name ?? $routeName), [
                'message' => json_encode([
                    'route' => $routeName,
                    'user' => $user->id,
                    'route_id' => $route->id ?? '-',
                    'route_name' => $route->name ?? '-',
                    'method' => $request->method(),
                ])
            ]);
            throw new HttpException(Response::HTTP_FORBIDDEN, 'Forbidden');
        }

        return $next($request);
    }

    private function getUserActions($user)
    {
        $allowedRoute = $user->getAllPermissions()->pluck('route_name')->toArray();

        return $allowedRoute;
    }
}
