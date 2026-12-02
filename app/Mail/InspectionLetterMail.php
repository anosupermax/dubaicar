<?php

namespace App\Mail;

use App\Models\InspectionLetter;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InspectionLetterMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public InspectionLetter $inspectionLetter,
        private string $pdfBytes,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Car Inspection Letter '.$this->inspectionLetter->reference,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.inspection-letter',
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromData(
                fn () => $this->pdfBytes,
                $this->inspectionLetter->reference.'.pdf',
            )->withMime('application/pdf'),
        ];
    }
}
