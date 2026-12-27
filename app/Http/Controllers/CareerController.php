<?php

namespace App\Http\Controllers;

use App\Mail\CareerApplicationSubmitted;
use App\Models\CareerApplication;
use App\Rules\HumanName;
use App\Rules\TrustedEmail;
use App\Rules\ValidIndianMobile;
use App\Rules\ValidResumeFile;
use App\Services\BotGuard;
use App\Services\EnsureSubmissionColumns;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class CareerController extends Controller
{
    private const WHATSAPP_NUMBER = '919506562637';

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        BotGuard::assertHuman($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120', new HumanName()],
            'email' => ['required', 'string', 'max:150', new TrustedEmail()],
            'phone' => ['required', 'string', new ValidIndianMobile()],
            'address' => ['required', 'string', 'min:5', 'max:255'],
            'pin_code' => ['required', 'digits:6', 'not_in:000000,111111,222222,333333,444444,555555,666666,777777,888888,999999'],
            'about' => ['required', 'string', 'min:10', 'max:2000'],
            'resume' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:10240', new ValidResumeFile()],
        ], [
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'phone.required' => 'Please enter your mobile number.',
            'address.required' => 'Please enter your full address.',
            'pin_code.digits' => 'Enter a valid 6-digit pin code.',
            'pin_code.not_in' => 'Please enter a real area pin code.',
            'about.min' => 'Please write a few words about yourself.',
            'resume.required' => 'Please upload your resume (PDF, DOC, or DOCX, max 10 MB).',
            'resume.file' => 'Please upload a valid resume file.',
            'resume.mimes' => 'Resume must be a PDF, DOC, or DOCX file.',
            'resume.max' => 'Resume file size must not exceed 10 MB.',
        ]);

        $applicantEmail = strtolower(trim($validated['email']));

        if (! EmailVerificationController::hasVerifiedEmail($request, 'career', $applicantEmail)) {
            throw ValidationException::withMessages([
                'email' => ['Please verify your email address using the OTP code before submitting.'],
            ]);
        }

        EnsureSubmissionColumns::sync();

        $resumePath = null;
        $resumeOriginalName = null;

        if ($request->hasFile('resume')) {
            $file = $request->file('resume');
            $resumePath = $file->store('resumes', 'local');
            $safeName = preg_replace('/[^\w.\- ()]/u', '_', basename($file->getClientOriginalName()));
            $resumeOriginalName = mb_substr($safeName ?: 'resume.pdf', 0, 180);
        }

        $attributes = [
            'name' => preg_replace('/\s+/', ' ', trim($validated['name'])),
            'email' => $applicantEmail,
            'phone' => trim($validated['phone']),
            'address' => trim($validated['address']),
            'pin_code' => trim($validated['pin_code']),
            'about' => trim($validated['about']),
            'ip_address' => $request->ip(),
            'status' => 'new',
        ];

        if ($resumePath !== null && Schema::hasColumn('career_applications', 'resume_path')) {
            $attributes['resume_path'] = $resumePath;
            if (Schema::hasColumn('career_applications', 'resume_original_name')) {
                $attributes['resume_original_name'] = $resumeOriginalName;
            }
        }

        try {
            $application = CareerApplication::create($attributes);
        } catch (Throwable $exception) {
            if ($resumePath !== null) {
                Storage::disk('local')->delete($resumePath);
            }
            throw $exception;
        }

        EmailVerificationController::consumeVerifiedEmail($request, 'career');

        $adminEmail = config('mail.admin_address');
        if (filled($adminEmail)) {
            try {
                Mail::to($adminEmail)->send(
                    new CareerApplicationSubmitted($application, $resumePath, $resumeOriginalName)
                );
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        $resumeNote = $resumeOriginalName
            ? "Resume: {$resumeOriginalName} (submitted via website)\n"
            : '';

        $text = "Hello Vishwajeet Banking Point, I would like to join your team.\n\n"
            ."Name: {$application->name}\n"
            ."Email: {$application->email}\n"
            ."Contact: {$application->phone}\n"
            ."Address: {$application->address}\n"
            ."Pin code: {$application->pin_code}\n"
            .$resumeNote
            ."About me: {$application->about}";

        $whatsappUrl = 'https://wa.me/'.self::WHATSAPP_NUMBER.'?text='.rawurlencode($text);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'whatsapp_url' => $whatsappUrl,
                'message' => 'Your application has been saved and WhatsApp should open with your application ready to send.',
            ]);
        }

        return back()
            ->with('career_success', 'Your application has been saved successfully.')
            ->with('whatsapp_url', $whatsappUrl);
    }
}
