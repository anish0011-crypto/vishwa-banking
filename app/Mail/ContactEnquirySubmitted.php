<?php

namespace App\Mail;

use App\Models\ContactEnquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactEnquirySubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public ?string $visitorEmail;

    public function __construct(
        public ContactEnquiry $enquiry,
        ?string $visitorEmail = null,
    ) {
        $this->visitorEmail = $visitorEmail ?? $enquiry->email;
    }

    public function envelope(): Envelope
    {
        $replyTo = filled($this->visitorEmail)
            ? [new Address($this->visitorEmail, $this->enquiry->name)]
            : [];

        return new Envelope(
            replyTo: $replyTo,
            subject: "New Contact Enquiry: {$this->enquiry->service} - {$this->enquiry->name}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-enquiry',
        );
    }
}
