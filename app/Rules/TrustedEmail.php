<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class TrustedEmail implements ValidationRule
{
    /**
     * Common disposable, temporary, and test email domains to block.
     *
     * @var list<string>
     */
    private const BLOCKED_DOMAINS = [
        '10minutemail.com',
        '10minutemail.net',
        '20minutemail.com',
        'anonbox.net',
        'burnermail.io',
        'crazymailing.com',
        'discard.email',
        'dispostable.com',
        'dropmail.me',
        'dummy.com',
        'emailondeck.com',
        'example.com',
        'example.net',
        'example.org',
        'fake.com',
        'fakeinbox.com',
        'fakemail.net',
        'getairmail.com',
        'getnada.com',
        'guerrillamail.biz',
        'guerrillamail.com',
        'guerrillamail.de',
        'guerrillamail.net',
        'guerrillamail.org',
        'harakirimail.com',
        'inboxkitten.com',
        'incognitomail.org',
        'invalid',
        'jetable.org',
        'localhost',
        'mailcatch.com',
        'maildrop.cc',
        'mailinator.com',
        'mailinator.net',
        'mailnesia.com',
        'mintemail.com',
        'moakt.com',
        'mohmal.com',
        'mytemp.email',
        'nada.email',
        'sharklasers.com',
        'spambox.us',
        'spamgourmet.com',
        'temp-mail.io',
        'temp-mail.org',
        'tempail.com',
        'tempmail.com',
        'tempmail.net',
        'tempr.email',
        'test.com',
        'throwawaymail.com',
        'tmail.ws',
        'trashmail.com',
        'trashmail.net',
        'wegwerfmail.de',
        'yopmail.com',
        'yopmail.fr',
        'yopmail.net',
    ];

    /**
     * Obvious dummy local-parts commonly entered as fake identities.
     *
     * @var list<string>
     */
    private const BLOCKED_LOCAL_PARTS = [
        'test',
        'testing',
        'fake',
        'fakemail',
        'dummy',
        'asdf',
        'asdfgh',
        'qwerty',
        'sample',
        'spam',
        'nobody',
        'noreply',
        'no-reply',
        'null',
        'none',
        'xyz',
        'abc',
        'abcd',
        '1234',
        '12345',
        '123456',
        '123456789',
        '1234567890',
    ];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('Please enter a valid email address.');

            return;
        }

        $email = strtolower(trim($value));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || ! str_contains($email, '@')) {
            $fail('Please enter a valid email address.');

            return;
        }

        [$local, $domain] = explode('@', $email, 2);

        if ($local === '' || $domain === '' || ! str_contains($domain, '.')) {
            $fail('Please enter a valid email address.');

            return;
        }

        if (in_array($local, self::BLOCKED_LOCAL_PARTS, true)) {
            $fail('Please enter your real email address rather than a dummy address.');

            return;
        }

        foreach (self::BLOCKED_DOMAINS as $blocked) {
            if ($domain === $blocked || str_ends_with($domain, '.'.$blocked)) {
                $fail('Disposable or temporary email addresses are not allowed. Please use a real email.');

                return;
            }
        }

        // Reject typo/non-existent domains when DNS resolution is available
        if (function_exists('checkdnsrr') && @checkdnsrr('gmail.com', 'MX')) {
            if (! @checkdnsrr($domain, 'MX') && ! @checkdnsrr($domain, 'A')) {
                $fail('This email domain does not appear to accept emails. Please check for typos.');
            }
        }
    }
}
