<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

class ValidResumeFile implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile || ! $value->isValid()) {
            $fail('Please upload a valid resume file.');

            return;
        }

        $ext = strtolower($value->getClientOriginalExtension());
        $path = $value->getRealPath();

        if (! $path || ! is_readable($path)) {
            $fail('Unable to verify the uploaded resume file.');

            return;
        }

        $handle = fopen($path, 'rb');
        if ($handle === false) {
            $fail('Unable to verify the uploaded resume file.');

            return;
        }

        $header = fread($handle, 8) ?: '';
        fclose($handle);

        $validSignature = match ($ext) {
            'pdf' => str_starts_with($header, '%PDF-'),
            'docx' => str_starts_with($header, "PK\x03\x04"),
            'doc' => str_starts_with($header, "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1"),
            default => false,
        };

        if (! $validSignature) {
            $fail('The uploaded file does not appear to be a valid PDF, DOC, or DOCX document.');
        }
    }
}
