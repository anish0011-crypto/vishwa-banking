<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidIndianMobile implements ValidationRule
{
    private const BLOCKED_NUMBERS = [
        '6666666666',
        '7777777777',
        '8888888888',
        '9999999999',
        '9876543210',
        '6789012345',
        '9898989898',
        '9090909090',
        '9999900000',
        '9999999990',
        '8000000000',
        '7000000000',
        '6000000000',
        '9000000000',
    ];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $phone = is_string($value) ? trim($value) : '';

        if (! preg_match('/^[6-9][0-9]{9}$/', $phone)) {
            $fail('Enter a valid 10-digit Indian mobile number.');

            return;
        }

        if (in_array($phone, self::BLOCKED_NUMBERS, true) || preg_match('/^(\d)\1{9}$/', $phone)) {
            $fail('Please enter a real mobile number.');

            return;
        }

        if (count(array_unique(str_split($phone))) <= 2) {
            $fail('Please enter a valid mobile number.');
        }
    }
}
