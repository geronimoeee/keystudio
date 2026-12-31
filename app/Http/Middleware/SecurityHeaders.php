<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        // Other sites may not frame the app (clickjacking), and uploads are never re-guessed as another type.
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        // No plugins, and no <base> tag that would send the page's links elsewhere.
        $response->headers->set('Content-Security-Policy', "base-uri 'self'; object-src 'none'; frame-ancestors 'self'");
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        return $response;
    }
}
