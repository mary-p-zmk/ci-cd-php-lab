<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRequestIntegrity
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->header('X-Fitness-Client') !== 'fitness-app') {
            return response()->json([
                'message' => 'Доступ заборонено. Некоректний клієнтський заголовок.',
            ], 403);
        }

        $response = $next($request);

        $response->headers->set('X-Security-Policy', 'Enforced');

        return $response;
    }
}
