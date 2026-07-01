<?php

namespace App\Http\Middleware;

use App\Services\AuthService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JwtMiddleware
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Handle incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $authHeader = $request->header('Authorization');
        $token = null;

        if ($authHeader && str_starts_with($authHeader, 'Bearer ')) {
            $token = substr($authHeader, 7);
        } else {
            // Fallback to token query parameter or cookie (useful for file downloads/CSV exports)
            $token = $request->query('token') ?: $request->cookie('token');
        }

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Token topilmadi. Tizimga kiring.'
            ], 401);
        }

        $user = $this->authService->getUserFromToken($token);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Yaroqsiz yoki muddati o\'tgan token.'
            ], 401);
        }

        // Inject the resolved user into the request
        $request->setUserResolver(fn () => $user);
        
        // Also add user as dynamic attribute
        $request->attributes->set('authenticated_user', $user);

        return $next($request);
    }
}
