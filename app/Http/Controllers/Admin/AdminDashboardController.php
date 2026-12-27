<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CareerApplication;
use App\Models\ContactEnquiry;
use App\Services\EnsureSubmissionColumns;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AdminDashboardController extends Controller
{
    public const CONTACT_STATUSES = ['new', 'contacted', 'closed'];

    public const CAREER_STATUSES = ['new', 'reviewed', 'shortlisted', 'rejected'];

    public function index(Request $request): View
    {
        EnsureSubmissionColumns::sync();
        $this->reconcileUnlinkedResumes();

        $activeTab = $request->query('tab') === 'careers' ? 'careers' : 'contacts';
        $search = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $contactQuery = ContactEnquiry::query()->latest();
        $careerQuery = CareerApplication::query()->latest();

        if ($activeTab === 'contacts') {
            if ($search !== '') {
                $hasEmailCol = Schema::hasColumn('contact_enquiries', 'email');
                $contactQuery->where(function ($q) use ($search, $hasEmailCol) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('service', 'like', "%{$search}%")
                        ->orWhere('message', 'like', "%{$search}%");
                    if ($hasEmailCol) {
                        $q->orWhere('email', 'like', "%{$search}%");
                    }
                });
            }
            if (in_array($statusFilter, self::CONTACT_STATUSES, true)) {
                $contactQuery->where('status', $statusFilter);
            }
        } else {
            if ($search !== '') {
                $careerQuery->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%")
                        ->orWhere('pin_code', 'like', "%{$search}%");
                });
            }
            if (in_array($statusFilter, self::CAREER_STATUSES, true)) {
                $careerQuery->where('status', $statusFilter);
            }
        }

        return view('admin.dashboard', [
            'activeTab' => $activeTab,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'contactCount' => ContactEnquiry::count(),
            'careerCount' => CareerApplication::count(),
            'newContactCount' => ContactEnquiry::where('status', 'new')->count(),
            'newCareerCount' => CareerApplication::where('status', 'new')->count(),
            'contacts' => $contactQuery->paginate(12, ['*'], 'contacts_page')->withQueryString(),
            'careers' => $careerQuery->paginate(12, ['*'], 'careers_page')->withQueryString(),
            'contactStatuses' => self::CONTACT_STATUSES,
            'careerStatuses' => self::CAREER_STATUSES,
        ]);
    }

    public function updateContactStatus(Request $request, ContactEnquiry $enquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(self::CONTACT_STATUSES)],
        ]);

        $enquiry->update(['status' => $validated['status']]);

        return back()->with('status', "Enquiry #{$enquiry->id} marked as {$validated['status']}.");
    }

    public function destroyContact(ContactEnquiry $enquiry): RedirectResponse
    {
        $id = $enquiry->id;
        $enquiry->delete();

        return back()->with('status', "Contact enquiry #{$id} deleted.");
    }

    public function updateCareerStatus(Request $request, CareerApplication $application): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(self::CAREER_STATUSES)],
        ]);

        $application->update(['status' => $validated['status']]);

        return back()->with('status', "Application #{$application->id} marked as {$validated['status']}.");
    }

    public function destroyCareer(CareerApplication $application): RedirectResponse
    {
        $id = $application->id;

        if (filled($application->resume_path) && Storage::disk('local')->exists($application->resume_path)) {
            Storage::disk('local')->delete($application->resume_path);
        }

        $application->delete();

        return back()->with('status', "Career application #{$id} deleted.");
    }

    public function downloadResume(Request $request, CareerApplication $application): BinaryFileResponse
    {
        EnsureSubmissionColumns::sync();

        $path = (string) ($application->resume_path ?? '');
        abort_if($path === '' || ! Storage::disk('local')->exists($path), 404, 'Resume file not found.');

        $downloadName = preg_replace('/[^\w.\- ()]/u', '_', basename($application->resume_original_name ?: basename($path))) ?: 'resume.pdf';
        $fullPath = Storage::disk('local')->path($path);
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        $headers = [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0, private',
        ];

        if ($request->boolean('view') && $ext === 'pdf') {
            $headers['Content-Type'] = 'application/pdf';

            return response()->file($fullPath, array_merge($headers, [
                'Content-Disposition' => 'inline; filename="'.$downloadName.'"',
            ]));
        }

        return response()->download($fullPath, $downloadName, $headers);
    }

    /**
     * Safely attach an unlinked resume file on disk if it was uploaded before the schema migration ran.
     */
    private function reconcileUnlinkedResumes(): void
    {
        $missing = CareerApplication::query()
            ->where(function ($q) {
                $q->whereNull('resume_path')->orWhere('resume_path', '');
            })
            ->get();

        if ($missing->isEmpty()) {
            return;
        }

        $linkedPaths = CareerApplication::query()
            ->whereNotNull('resume_path')
            ->where('resume_path', '!=', '')
            ->pluck('resume_path')
            ->all();

        $unlinkedFiles = collect(Storage::disk('local')->files('resumes'))
            ->reject(fn (string $file) => in_array($file, $linkedPaths, true))
            ->values();

        if ($unlinkedFiles->isEmpty()) {
            return;
        }

        foreach ($missing as $application) {
            $submittedAt = $application->created_at?->timestamp;
            if (! $submittedAt) {
                continue;
            }

            $matched = $unlinkedFiles->first(function (string $file) use ($submittedAt) {
                $mtime = Storage::disk('local')->lastModified($file);

                return abs($mtime - $submittedAt) <= 120;
            });

            if ($matched) {
                $ext = strtoupper(pathinfo($matched, PATHINFO_EXTENSION) ?: 'PDF');
                $application->update([
                    'resume_path' => $matched,
                    'resume_original_name' => $application->resume_original_name ?: "Resume-{$application->id}.".strtolower($ext),
                ]);
                $unlinkedFiles = $unlinkedFiles->reject(fn (string $f) => $f === $matched)->values();
            }
        }
    }
}
