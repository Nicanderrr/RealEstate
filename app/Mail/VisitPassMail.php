<?php

namespace App\Mail;

use App\Models\Visit;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VisitPassMail extends Mailable
{
    use Queueable, SerializesModels;

    public ?string $qrBinary = null;
    public ?string $qrMime = null;
    public ?string $qrExtension = null;

    public function __construct(
        public Visit $visit,
        public string $token,
        public ?string $qrDataUri,
    ) {
        $this->parseQrDataUri();
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Visit QR Pass',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.visit-pass',
        );
    }

    public function build(): static
    {
        if ($this->qrBinary && $this->qrMime && $this->qrExtension) {
            $this->attachData($this->qrBinary, 'visit-qr.' . $this->qrExtension, ['mime' => $this->qrMime]);
        }

        return $this;
    }

    private function parseQrDataUri(): void
    {
        if (!is_string($this->qrDataUri) || !str_starts_with($this->qrDataUri, 'data:image/')) {
            return;
        }

        $parts = explode(',', $this->qrDataUri, 2);
        if (count($parts) !== 2) {
            return;
        }

        $meta = $parts[0];
        $payload = $parts[1];

        $isBase64 = str_contains($meta, ';base64');
        $mime = str_replace(['data:', ';base64'], '', $meta);
        $binary = $isBase64 ? base64_decode($payload, true) : urldecode($payload);
        if ($binary === false || $binary === '') {
            return;
        }

        $extension = match ($mime) {
            'image/png' => 'png',
            'image/svg+xml' => 'svg',
            'image/jpeg' => 'jpg',
            'image/jpg' => 'jpg',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
            default => null,
        };

        if (!$extension) {
            return;
        }

        $this->qrBinary = $binary;
        $this->qrMime = $mime;
        $this->qrExtension = $extension;
    }
}
