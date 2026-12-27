<?php

namespace App\Http\Controllers;

use App\Mail\EmailVerificationOtp;
use App\Rules\TrustedEmail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Throwable;

class EmailVerificationController extends Controller
{
    private const OTP_TTL_SECONDS = 600;

    private const RESEND_COOLDOWN_SECONDS = 60;

    private const MAX_ATTEMPTS = 5;

    private const VERIFIED_TTL_SECONDS = 1800;

    public function send(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'max:150', new TrustedEmail()],
            'purpose' => ['required', Rule::in(['contact', 'career'])],
        ], [
            'email.required' => 'Please enter your email address first.',
        ]);

        $email = strtolower(trim($validated['email']));
        $purpose = $validated['purpose'];
        $cacheKey = $this->otpCacheKey($request->session()->getId(), $purpose, $email);

        $existing = Cache::get($cacheKey);
        if (is_array($existing) && isset($existing['sent_at'])) {
            $wait = self::RESEND_COOLDOWN_SECONDS - (now()->timestamp - (int) $existing['sent_at']);
            if ($wait > 0) {
                return response()->json([
                    'success' => false,
                    'message' => "Please wait {$wait} seconds before requesting a new code.",
                    'retry_after' => $wait,
                ], 429);
            }
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $purposeLabel = $purpose === 'career' ? 'Team Application' : 'Contact Enquiry';

        try {
            Mail::to($email)->send(new EmailVerificationOtp($otp, $purposeLabel));
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'success' => false,
                'message' => 'Unable to send verification code to this email. Please verify your email address and try again.',
            ], 503);
        }

        Cache::put($cacheKey, [
            'hash' => Hash::make($otp),
            'attempts' => 0,
            'sent_at' => now()->timestamp,
        ], self::OTP_TTL_SECONDS);

        $request->session()->forget("verified_email.{$purpose}");

        return response()->json([
            'success' => true,
            'cooldown' => self::RESEND_COOLDOWN_SECONDS,
            'message' => "Verification code sent to {$email}. Please check your inbox (and spam folder).",
        ]);
    }

    public function verify(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'max:150', new TrustedEmail()],
            'purpose' => ['required', Rule::in(['contact', 'career'])],
            'otp' => ['required', 'digits:6'],
        ], [
            'email.required' => 'Please enter your email address.',
            'otp.required' => 'Please enter the 6-digit verification code.',
            'otp.digits' => 'Verification code must be 6 digits.',
        ]);

        $email = strtolower(trim($validated['email']));
        $purpose = $validated['purpose'];
        $cacheKey = $this->otpCacheKey($request->session()->getId(), $purpose, $email);

        $record = Cache::get($cacheKey);
        if (! is_array($record) || empty($record['hash'])) {
            return response()->json([
                'success' => false,
                'message' => 'Verification code expired or not requested. Please click Send OTP again.',
            ], 422);
        }

        $attempts = (int) ($record['attempts'] ?? 0);
        if ($attempts >= self::MAX_ATTEMPTS) {
            Cache::forget($cacheKey);

            return response()->json([
                'success' => false,
                'message' => 'Too many incorrect attempts. Please request a new OTP.',
            ], 422);
        }

        if (! Hash::check($validated['otp'], $record['hash'])) {
            $attempts++;
            if ($attempts >= self::MAX_ATTEMPTS) {
                Cache::forget($cacheKey);
            } else {
                $record['attempts'] = $attempts;
                Cache::put($cacheKey, $record, self::OTP_TTL_SECONDS);
            }

            $remaining = self::MAX_ATTEMPTS - $attempts;

            return response()->json([
                'success' => false,
                'message' => $remaining > 0
                    ? "Invalid verification code. {$remaining} attempt(s) remaining."
                    : 'Too many incorrect attempts. Please request a new OTP.',
            ], 422);
        }

        Cache::forget($cacheKey);
        $request->session()->put("verified_email.{$purpose}", [
            'email' => $email,
            'verified_at' => now()->timestamp,
        ]);

        return response()->json([
            'success' => true,
            'email' => $email,
            'message' => 'Email verified successfully!',
        ]);
    }

    public static function hasVerifiedEmail(Request $request, string $purpose, string $email): bool
    {
        $record = $request->session()->get("verified_email.{$purpose}");
        if (! is_array($record)) {
            return false;
        }

        $verifiedEmail = strtolower((string) ($record['email'] ?? ''));
        $verifiedAt = (int) ($record['verified_at'] ?? 0);

        return $verifiedEmail === strtolower(trim($email))
            && $verifiedAt > 0
            && (now()->timestamp - $verifiedAt) <= self::VERIFIED_TTL_SECONDS;
    }

    public static function consumeVerifiedEmail(Request $request, string $purpose): void
    {
        $request->session()->forget("verified_email.{$purpose}");
    }

    private function otpCacheKey(string $sessionId, string $purpose, string $email): string
    {
        return 'email_otp:'.hash('sha256', "{$sessionId}|{$purpose}|{$email}");
    }
}
