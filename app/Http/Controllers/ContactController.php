<?php

namespace App\Http\Controllers;

use App\Mail\ContactEnquirySubmitted;
use App\Models\ContactEnquiry;
use App\Rules\HumanName;
use App\Rules\TrustedEmail;
use App\Rules\ValidIndianMobile;
use App\Services\BotGuard;
use App\Services\EnsureSubmissionColumns;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('pages.contact');
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        BotGuard::assertHuman($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120', new HumanName()],
            'email' => ['required', 'string', 'max:150', new TrustedEmail()],
            'phone' => ['required', 'string', new ValidIndianMobile()],
            'service' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'name.required' => 'Please enter your full name.',
            'name.min' => 'Name must be at least 3 characters.',
            'email.required' => 'Please enter your email address.',
            'phone.required' => 'Please enter your mobile number.',
            'service.required' => 'Please choose a service.',
            'message.required' => 'Please enter your message.',
            'message.min' => 'Please write at least 10 characters.',
        ]);

        EnsureSubmissionColumns::sync();

        $visitorEmail = strtolower(trim($validated['email']));

        if (! EmailVerificationController::hasVerifiedEmail($request, 'contact', $visitorEmail)) {
            throw ValidationException::withMessages([
                'email' => ['Please verify your email address using the OTP code before submitting.'],
            ]);
        }

        $attributes = [
            'name' => preg_replace('/\s+/', ' ', trim($validated['name'])),
            'phone' => trim($validated['phone']),
            'service' => trim($validated['service']),
            'message' => trim($validated['message']),
            'ip_address' => $request->ip(),
            'status' => 'new',
        ];

        if (Schema::hasColumn('contact_enquiries', 'email')) {
            $attributes['email'] = $visitorEmail;
        }

        $enquiry = ContactEnquiry::create($attributes);
        EmailVerificationController::consumeVerifiedEmail($request, 'contact');

        $adminEmail = config('mail.admin_address');
        if (filled($adminEmail)) {
            try {
                Mail::to($adminEmail)->send(new ContactEnquirySubmitted($enquiry, $visitorEmail));
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your enquiry has been saved. Vishwajeet Banking Point will contact you soon.',
            ]);
        }

        return back()->with('contact_success', 'Thank you! Your enquiry has been saved. Vishwajeet Banking Point will contact you soon.');
    }
}
