<?php

namespace App\Mail;

use App\Models\CareerApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class CareerApplicationSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public ?string $resumePath;

    public ?string $resumeOriginalName;

    public function __construct(
        public CareerApplication $application,
        ?string $resumePath = null,
        ?string $resumeOriginalName = null,
    ) {
        $this->resumePath = $resumePath ?? $application->resume_path;
        $this->resumeOriginalName = $resumeOriginalName ?? $application->resume_original_name;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [
                new Address($this->application->email, $this->application->name),
            ],
            subject: "New Team Application - {$this->application->name}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.career-application',
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        if (blank($this->resumePath) || ! Storage::disk('local')->exists($this->resumePath)) {
            return [];
        }

        return [
            Attachment::fromStorageDisk('local', $this->resumePath)
                ->as($this->resumeOriginalName ?: basename($this->resumePath)),
        ];
    }
}
