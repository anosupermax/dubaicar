<?php

namespace App\Mail;

use App\Models\InspectionReport;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InspectionReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public InspectionReport $inspectionReport,
        private string $pdfBytes,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Vehicle Inspection Report '.$this->inspectionReport->reference,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.inspection-report',
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromData(
                fn () => $this->pdfBytes,
                $this->inspectionReport->reference.'.pdf',
            )->withMime('application/pdf'),
        ];
    }
}
