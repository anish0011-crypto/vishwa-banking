<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AdminAuthController extends Controller
{
    private const MAX_ATTEMPTS = 5;

    private const LOCKOUT_SECONDS = 300;

    public function showLogin(Request $request): Response|RedirectResponse
    {
        if ($request->session()->get('admin_authenticated', false)) {
            return redirect()->route('admin.dashboard');
        }

        return response()
            ->view('admin.login')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, private')
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string', 'max:200'],
        ], [
            'email.required' => 'Please enter your admin email.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Please enter your password.',
        ]);

        $throttleKey = $this->throttleKey($request, $validated['email']);
        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => "Too many failed login attempts. Try again in {$seconds} seconds."]);
        }

        $configuredEmail = strtolower(trim((string) config('admin.email')));
        $configuredHash = (string) config('admin.password_hash');
        $configuredPassword = (string) config('admin.password');

        if ($configuredEmail === '' || ($configuredHash === '' && $configuredPassword === '')) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Admin login is not configured. Please set ADMIN_EMAIL and ADMIN_PASSWORD in .env.']);
        }

        $emailMatches = hash_equals(
            hash('sha256', $configuredEmail),
            hash('sha256', strtolower(trim($validated['email'])))
        );

        $passwordMatches = $configuredHash !== ''
            ? Hash::check($validated['password'], $configuredHash)
            : hash_equals(hash('sha256', $configuredPassword), hash('sha256', $validated['password']));

        if (! ($emailMatches && $passwordMatches)) {
            RateLimiter::hit($throttleKey, self::LOCKOUT_SECONDS);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Invalid admin email or password.']);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();
        $request->session()->put([
            'admin_authenticated' => true,
            'admin_email' => $configuredEmail,
            'admin_last_active' => now()->timestamp,
        ]);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['admin_authenticated', 'admin_email', 'admin_last_active']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('status', 'You have been signed out safely.');
    }

    private function throttleKey(Request $request, string $email): string
    {
        return 'admin-login:'.Str::lower(trim($email)).'|'.$request->ip();
    }
}
