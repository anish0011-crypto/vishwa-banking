<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\ValidationException;
use Throwable;

class BotGuard
{
    private const MIN_FILL_SECONDS = 2;

    private const MAX_FORM_AGE_SECONDS = 14400; // 4 hours

    public static function assertHuman(Request $request): void
    {
        if (filled($request->input('website'))) {
            throw ValidationException::withMessages([
                'name' => ['Automated submissions are not allowed.'],
            ]);
        }

        $token = $request->input('_form_ts');
        if (! is_string($token) || $token === '') {
            throw ValidationException::withMessages([
                'name' => ['Please refresh the page and submit the form again.'],
            ]);
        }

        try {
            $createdAt = (int) Crypt::decryptString($token);
        } catch (Throwable) {
            throw ValidationException::withMessages([
                'name' => ['Invalid form security token. Please refresh the page and try again.'],
            ]);
        }

        $elapsed = now()->timestamp - $createdAt;
        if ($elapsed < self::MIN_FILL_SECONDS) {
            throw ValidationException::withMessages([
                'name' => ['Please take a moment to review your details before submitting.'],
            ]);
        }

        if ($elapsed > self::MAX_FORM_AGE_SECONDS) {
            throw ValidationException::withMessages([
                'name' => ['This form has expired. Please refresh the page and try again.'],
            ]);
        }
    }
}
