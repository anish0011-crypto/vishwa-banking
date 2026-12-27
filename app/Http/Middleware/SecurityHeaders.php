<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $contentType = strtolower((string) $response->headers->get('Content-Type', ''));
        $objectSrc = str_contains($contentType, 'application/pdf') ? "'self'" : "'none'";

        $response->headers->set(
            'Content-Security-Policy',
            "default-src 'self'; "
            ."script-src 'self' https://cdn.jsdelivr.net; "
            ."style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://fonts.googleapis.com; "
            ."font-src 'self' https://cdn.jsdelivr.net https://fonts.gstatic.com data:; "
            ."img-src 'self' data:; "
            ."connect-src 'self'; "
            ."base-uri 'self'; "
            ."form-action 'self'; "
            ."object-src {$objectSrc}; "
            ."frame-ancestors 'self';"
        );
        $response->headers->remove('X-Powered-By');

        return $response;
    }
}
