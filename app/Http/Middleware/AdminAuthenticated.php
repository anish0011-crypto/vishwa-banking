<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->get('admin_authenticated', false)) {
            return redirect()
                ->route('admin.login')
                ->with('error', 'Please sign in to access the admin panel.');
        }

        $timeoutSeconds = max(5, (int) config('admin.session_timeout_minutes', 30)) * 60;
        $lastActive = (int) $request->session()->get('admin_last_active', 0);

        if ($lastActive > 0 && (now()->timestamp - $lastActive) > $timeoutSeconds) {
            $request->session()->forget(['admin_authenticated', 'admin_email', 'admin_last_active']);
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('admin.login')
                ->with('error', 'Your admin session timed out due to inactivity. Please sign in again.');
        }

        $request->session()->put('admin_last_active', now()->timestamp);

        $response = $next($request);

        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, private');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive');

        return $response;
    }
}
