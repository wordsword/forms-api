<?php

namespace Api\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class VerifyRequest
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethodSafe()) {
            return $next($request);
        }
        
        if ($request->header('X-Requested-With') !== 'XMLHttpRequest') {
            return response()->json([
                'message' => 'Forbidden: Invalid request signature.'
            ], 403);
        }

        $allowedOrigins = config('cors.allowed_origins', []);

        $origin = $request->header('Origin') ?: $request->header('Referer'); 
        
        if (!$origin) {
            return response()->json([
                'message' => 'Forbidden: Missing Origin or Referer header.'
            ], 403);
        }

        $requestHost = parse_url($origin, PHP_URL_HOST);
        $allowedHosts = array_map(fn($url) => parse_url($url, PHP_URL_HOST), $allowedOrigins);

        if (!in_array($requestHost, $allowedHosts, true) && $allowedHosts !== ['*']) {
            return response()->json([
                'message' => 'Forbidden: Untrusted Origin or Referer domain.'
            ], 403);
        }

        return $next($request);
    }
}