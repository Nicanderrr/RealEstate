<?php

namespace App\Mail;

use App\Models\Visit;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ResidentVisitCheckedInMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Visit $visit,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Visitor Check-In Alert',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.resident-visit-checked-in',
        );
    }
}
