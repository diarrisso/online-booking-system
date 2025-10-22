<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentRescheduledMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public Appointment $appointment;

    public ?string $oldDate;

    public ?string $oldTime;

    /**
     * Create a new message instance.
     */
    public function __construct(Appointment $appointment, ?string $oldDate = null, ?string $oldTime = null)
    {
        $this->appointment = $appointment;
        $this->oldDate = $oldDate;
        $this->oldTime = $oldTime;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre rendez-vous a été reprogrammé',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.appointment-rescheduled',
            with: [
                'appointment' => $this->appointment,
                'patient' => $this->appointment->patient,
                'doctor' => $this->appointment->doctor ?? $this->appointment->user,
                'oldDate' => $this->oldDate,
                'oldTime' => $this->oldTime,
                'newDate' => $this->appointment->appointment_date->format('d/m/Y'),
                'newTime' => $this->appointment->appointment_date->format('H:i'),
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
