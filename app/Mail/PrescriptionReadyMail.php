<?php

namespace App\Mail;

use App\Models\Prescription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class PrescriptionReadyMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $prescription;

    /**
     * Create a new message instance.
     */
    public function __construct(Prescription $prescription)
    {
        $this->prescription = $prescription;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre ordonnance est prête - Cabinet MedCare',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.prescription-ready',
            with: ['prescription' => $this->prescription],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        $attachments = [];

        // Attach PDF if generated
        if ($this->prescription->pdf_path && Storage::disk('public')->exists($this->prescription->pdf_path)) {
            $attachments[] = Attachment::fromPath(Storage::disk('public')->path($this->prescription->pdf_path))
                ->as('ordonnance_' . $this->prescription->prescription_number . '.pdf')
                ->withMime('application/pdf');
        }

        return $attachments;
    }
}
