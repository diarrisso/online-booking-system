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

    /**
     * Send OTP code for phone authentication
     */
    public function sendOtp(string $phoneNumber, string $code, ?string $appName = null): bool
    {
        $appName = $appName ?? config('app.name', 'Cabinet Médical');

        $message = "Votre code de vérification {$appName} est: {$code}\n\nValable 5 minutes.\nNe partagez jamais ce code.";

        return $this->send($phoneNumber, $message);
    }

    /**
     * Validate phone number format (international)
     */
    public static function validatePhoneNumber(string $phoneNumber): bool
    {
        // Format international: +XXX XXXXXXXXX
        return preg_match('/^\+[1-9]\d{1,14}$/', $phoneNumber) === 1;
    }

    /**
     * Format phone number to international format
     */
    public static function formatPhoneNumber(string $phoneNumber, string $countryCode = '224'): string
    {
        // Remove all non-numeric characters except +
        $phoneNumber = preg_replace('/[^\d+]/', '', $phoneNumber);

        // Replace 00 with +
        if (str_starts_with($phoneNumber, '00')) {
            $phoneNumber = '+'.substr($phoneNumber, 2);
        }

        // Add default country code if missing
        if (! str_starts_with($phoneNumber, '+')) {
            $phoneNumber = '+'.$countryCode.$phoneNumber;
        }

        return $phoneNumber;
    }

    /**
     * Get list of supported countries for phone auth
     */
    public static function getSupportedCountries(): array
    {
        return [
            // West Africa
            ['code' => 'GN', 'dial_code' => '+224', 'name' => 'Guinée', 'flag' => '🇬🇳'],
            ['code' => 'CI', 'dial_code' => '+225', 'name' => 'Côte d\'Ivoire', 'flag' => '🇨🇮'],
            ['code' => 'SN', 'dial_code' => '+221', 'name' => 'Sénégal', 'flag' => '🇸🇳'],
            ['code' => 'ML', 'dial_code' => '+223', 'name' => 'Mali', 'flag' => '🇲🇱'],
            ['code' => 'BF', 'dial_code' => '+226', 'name' => 'Burkina Faso', 'flag' => '🇧🇫'],
            ['code' => 'NE', 'dial_code' => '+227', 'name' => 'Niger', 'flag' => '🇳🇪'],
            ['code' => 'TG', 'dial_code' => '+228', 'name' => 'Togo', 'flag' => '🇹🇬'],
            ['code' => 'BJ', 'dial_code' => '+229', 'name' => 'Bénin', 'flag' => '🇧🇯'],

            // Central Africa
            ['code' => 'CM', 'dial_code' => '+237', 'name' => 'Cameroun', 'flag' => '🇨🇲'],
            ['code' => 'GA', 'dial_code' => '+241', 'name' => 'Gabon', 'flag' => '🇬🇦'],
            ['code' => 'CG', 'dial_code' => '+242', 'name' => 'Congo', 'flag' => '🇨🇬'],
            ['code' => 'CD', 'dial_code' => '+243', 'name' => 'RD Congo', 'flag' => '🇨🇩'],

            // Maghreb
            ['code' => 'MA', 'dial_code' => '+212', 'name' => 'Maroc', 'flag' => '🇲🇦'],
            ['code' => 'DZ', 'dial_code' => '+213', 'name' => 'Algérie', 'flag' => '🇩🇿'],
            ['code' => 'TN', 'dial_code' => '+216', 'name' => 'Tunisie', 'flag' => '🇹🇳'],

            // Europe
            ['code' => 'FR', 'dial_code' => '+33', 'name' => 'France', 'flag' => '🇫🇷'],
            ['code' => 'DE', 'dial_code' => '+49', 'name' => 'Allemagne', 'flag' => '🇩🇪'],
            ['code' => 'BE', 'dial_code' => '+32', 'name' => 'Belgique', 'flag' => '🇧🇪'],
            ['code' => 'CH', 'dial_code' => '+41', 'name' => 'Suisse', 'flag' => '🇨🇭'],
        ];
    }
}
