<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $confirmationUrl;

    /**
     * Create a new message instance.
     */
    public function __construct(protected Appointment $appointment) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $appointmentDate = $this->appointment->timeSlot?->start_time->format('Y-m-d') ?? 'TBD';
        $appointmentTime = $this->appointment->timeSlot?->start_time->format('H:i') ?? 'TBD';

        return new Envelope(
            subject: __('emails.appointment.confirmation.subject', [
                'date' => $appointmentDate,
                'time' => $appointmentTime,
            ]),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {

        $this->appointment->load(['patient', 'insurance', 'appointmentType', 'timeSlot', 'user']);
        $this->confirmationUrl = url("/appointments/confirm/{$this->appointment->confirmation_token}");

        return new Content(
            markdown: 'emails.appointments.confirmation',
            with: [
                'appointment' => $this->appointment,
                'url' => $this->confirmationUrl,
                'patient_name' => $this->appointment->patient->first_name.' '.$this->appointment->patient->last_name,
                'insurance' => $this->appointment->insurance,
                'appointmentType' => $this->appointment->appointmentType,
                'timeSlot' => $this->appointment->timeSlot,
            ]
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
