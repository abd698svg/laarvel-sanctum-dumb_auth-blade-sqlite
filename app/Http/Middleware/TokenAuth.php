<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Support\Facades\Cookie;

class TokenAuth
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Check Authorization header first
        if ($token = $request->bearerToken()) {
            $request->headers->set('Authorization', 'Bearer ' . $token);
            return $next($request);
        }
        
        // 2. Check for token in query string (for web redirects)
        if ($token = $request->query('token')) {
            $request->headers->set('Authorization', 'Bearer ' . $token);
            return $next($request);
        }
        
        // 3. Check flash/session data (from login redirect)
        if ($token = session('auth_token') || $request->session()->get('auth_token')) {
            $request->headers->set('Authorization', 'Bearer ' . $token);
            // Clear from session after use (one-time use)
            session()->forget('auth_token');
            return $next($request);
        }

        // 4. check if token input form submission
        if ($token = $request->input('currentToken')) {
            $request->headers->set('Authorization', 'Bearer ' . $token);
            return $next($request);
        }
        
        // 5. TokenAuth middleware
        if ($token = $request->cookie('auth_token')) {
            $request->headers->set('Authorization', 'Bearer ' . $token);
            return $next($request);
        }
        // No token found
        if ($request->expectsJson()) {
            return response()->json(['error' => 'Unauthorized. Token required.'], 401);
        }
    }
}