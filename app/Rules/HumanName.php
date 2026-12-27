<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class HumanName implements ValidationRule
{
    private const BLOCKED_NAMES = [
        'test',
        'testing',
        'test user',
        'fake',
        'fake name',
        'dummy',
        'asdf',
        'qwerty',
        'admin',
        'administrator',
        'unknown',
        'null',
        'none',
        'abc',
        'xyz',
    ];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('Please enter your real full name.');

            return;
        }

        $name = preg_replace('/\s+/', ' ', trim($value)) ?? '';
        $lower = mb_strtolower($name);

        if (mb_strlen($name) < 3 || in_array($lower, self::BLOCKED_NAMES, true)) {
            $fail('Please enter your real full name.');

            return;
        }

        // Must contain letters (supports Unicode/Indic scripts too) and no digits
        if (! preg_match('/^[\p{L}.\'\-\s]+$/u', $name) || ! preg_match('/\p{L}{2,}/u', $name)) {
            $fail('Name should contain valid alphabetic characters only.');

            return;
        }

        // Reject repeated single character like "aaaa"
        if (preg_match('/^([\p{L}])\1{2,}$/u', str_replace(' ', '', $lower))) {
            $fail('Please enter your real full name.');
        }
    }
}
