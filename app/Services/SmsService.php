<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected string $provider;

    protected ?string $accountSid;

    protected ?string $authToken;

    protected ?string $fromNumber;

    /**
     * Create a new SMS service instance.
     */
    public function __construct()
    {
        $this->provider = config('services.sms.provider', 'log');
        $this->accountSid = config('services.sms.twilio.account_sid');
        $this->authToken = config('services.sms.twilio.auth_token');
        $this->fromNumber = config('services.sms.twilio.from_number');
    }

    /**
     * Send an SMS message
     */
    public function send(string $to, string $message): bool
    {
        try {
            return match ($this->provider) {
                'twilio' => $this->sendViaTwilio($to, $message),
                'log' => $this->sendViaLog($to, $message),
                default => throw new Exception("Unsupported SMS provider: {$this->provider}"),
            };
        } catch (Exception $e) {
            Log::error('SMS sending failed', [
                'to' => $to,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Send appointment reminder SMS
     */
    public function sendAppointmentReminder($appointment): bool
    {
        $patient = $appointment->patient;
        $doctor = $appointment->doctor ?? $appointment->user;

        if (! $patient->user->phone) {
            Log::warning('Cannot send SMS: patient has no phone number', ['patient_id' => $patient->id]);

            return false;
        }

        $message = "Rappel: Vous avez un rendez-vous demain à {$appointment->appointment_date->format('H:i')} avec Dr. {$doctor->user->name}. Cabinet Médical.";

        return $this->send($patient->user->phone, $message);
    }

    /**
     * Send appointment confirmation SMS
     */
    public function sendAppointmentConfirmation($appointment): bool
    {
        $patient = $appointment->patient;
        $doctor = $appointment->doctor ?? $appointment->user;

        if (! $patient->user->phone) {
            return false;
        }

        $message = "Votre rendez-vous a été confirmé pour le {$appointment->appointment_date->format('d/m/Y à H:i')} avec Dr. {$doctor->user->name}. À bientôt !";

        return $this->send($patient->user->phone, $message);
    }

    /**
     * Send appointment cancellation SMS
     */
    public function sendAppointmentCancellation($appointment, ?string $reason = null): bool
    {
        $patient = $appointment->patient;

        if (! $patient->user->phone) {
            return false;
        }

        $message = "Votre rendez-vous du {$appointment->appointment_date->format('d/m/Y à H:i')} a été annulé.";

        if ($reason) {
            $message .= " Raison: {$reason}";
        }

        $message .= ' Merci de nous contacter pour reprogrammer.';

        return $this->send($patient->user->phone, $message);
    }

    /**
     * Send patient called notification (waiting room)
     */
    public function sendPatientCalledNotification($patient, $doctorName): bool
    {
        if (! $patient->user->phone) {
            return false;
        }

        $message = "Vous êtes appelé(e) par {$doctorName}. Veuillez vous présenter à la salle de consultation.";

        return $this->send($patient->user->phone, $message);
    }

    /**
     * Send test results notification
     */
    public function sendTestResultsNotification($patient): bool
    {
        if (! $patient->user->phone) {
            return false;
        }

        $message = 'Vos résultats d\'examens sont disponibles. Connectez-vous à votre espace patient pour les consulter.';

        return $this->send($patient->user->phone, $message);
    }

    /**
     * Send prescription ready notification
     */
    public function sendPrescriptionReady($patient): bool
    {
        if (! $patient->user->phone) {
            return false;
        }

        $message = 'Votre ordonnance est prête. Vous pouvez la récupérer au cabinet ou la télécharger depuis votre espace patient.';

        return $this->send($patient->user->phone, $message);
    }

    /**
     * Send via Twilio
     */
    protected function sendViaTwilio(string $to, string $message): bool
    {
        // Check if Twilio SDK is installed
        if (! class_exists(\Twilio\Rest\Client::class)) {
            Log::warning('Twilio SDK not installed, falling back to log');

            return $this->sendViaLog($to, $message);
        }

        if (! $this->accountSid || ! $this->authToken || ! $this->fromNumber) {
            throw new Exception('Twilio credentials not configured');
        }

        $client = new \Twilio\Rest\Client($this->accountSid, $this->authToken);

        $client->messages->create(
            $to,
            [
                'from' => $this->fromNumber,
                'body' => $message,
            ]
        );

        Log::info('SMS sent via Twilio', ['to' => $to]);

        return true;
    }

    /**
     * Send via log (for development/testing)
     */
    protected function sendViaLog(string $to, string $message): bool
    {
        Log::info('SMS would be sent', [
            'to' => $to,
            'message' => $message,
            'timestamp' => now()->toDateTimeString(),
        ]);

        return true;
    }
}
