<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use App\Models\PatientDocument;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Send appointment reminder notification
     *
     * @param Appointment $appointment
     * @param int $hoursBefore
     * @return bool
     */
    public function sendAppointmentReminder(Appointment $appointment, int $hoursBefore = 24): bool
    {
        try {
            $patient = $appointment->patient;
            $user = $patient->user;

            // Send email
            if ($user->email) {
                Mail::to($user->email)->send(
                    new \App\Mail\AppointmentReminderMail($appointment, $hoursBefore)
                );
            }

            // Send SMS if phone number exists
            if ($patient->phone) {
                $this->sendSms(
                    $patient->phone,
                    $this->getAppointmentReminderSmsText($appointment, $hoursBefore)
                );
            }

            Log::info('Appointment reminder sent', [
                'appointment_id' => $appointment->id,
                'patient_id' => $patient->id,
                'hours_before' => $hoursBefore
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send appointment reminder', [
                'appointment_id' => $appointment->id,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }

    /**
     * Send appointment confirmation notification
     *
     * @param Appointment $appointment
     * @return bool
     */
    public function sendAppointmentConfirmation(Appointment $appointment): bool
    {
        try {
            $patient = $appointment->patient;
            $user = $patient->user;

            if ($user->email) {
                Mail::to($user->email)->send(
                    new \App\Mail\AppointmentConfirmationMail($appointment)
                );
            }

            if ($patient->phone) {
                $this->sendSms(
                    $patient->phone,
                    $this->getAppointmentConfirmationSmsText($appointment)
                );
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send appointment confirmation', [
                'appointment_id' => $appointment->id,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }

    /**
     * Send appointment cancellation notification
     *
     * @param Appointment $appointment
     * @param string $reason
     * @return bool
     */
    public function sendAppointmentCancellation(Appointment $appointment, string $reason = ''): bool
    {
        try {
            $patient = $appointment->patient;
            $user = $patient->user;

            if ($user->email) {
                Mail::to($user->email)->send(
                    new \App\Mail\AppointmentCancellationMail($appointment, $reason)
                );
            }

            if ($patient->phone) {
                $this->sendSms(
                    $patient->phone,
                    $this->getAppointmentCancellationSmsText($appointment, $reason)
                );
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send appointment cancellation', [
                'appointment_id' => $appointment->id,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }

    /**
     * Send new document notification
     *
     * @param PatientDocument $document
     * @return bool
     */
    public function sendNewDocumentNotification(PatientDocument $document): bool
    {
        try {
            $patient = $document->patient;
            $user = $patient->user;

            if ($user->email && $document->is_shared_with_patient) {
                Mail::to($user->email)->send(
                    new \App\Mail\NewDocumentMail($document)
                );
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send new document notification', [
                'document_id' => $document->id,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }

    /**
     * Send prescription ready notification
     *
     * @param \App\Models\Prescription $prescription
     * @return bool
     */
    public function sendPrescriptionReadyNotification($prescription): bool
    {
        try {
            $patient = $prescription->patient;
            $user = $patient->user;

            if ($user->email) {
                Mail::to($user->email)->send(
                    new \App\Mail\PrescriptionReadyMail($prescription)
                );
            }

            if ($patient->phone) {
                $message = "Bonjour {$user->name}, votre ordonnance est prête. Consultez votre espace patient pour la télécharger.";
                $this->sendSms($patient->phone, $message);
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send prescription ready notification', [
                'prescription_id' => $prescription->id,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }

    /**
     * Send test results notification
     *
     * @param Patient $patient
     * @param string $testName
     * @return bool
     */
    public function sendTestResultsNotification(Patient $patient, string $testName): bool
    {
        try {
            $user = $patient->user;

            if ($user->email) {
                Mail::to($user->email)->send(
                    new \App\Mail\TestResultsMail($patient, $testName)
                );
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send test results notification', [
                'patient_id' => $patient->id,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }

    /**
     * Send SMS notification
     *
     * @param string $phoneNumber
     * @param string $message
     * @return bool
     */
    protected function sendSms(string $phoneNumber, string $message): bool
    {
        // TODO: Integrate with SMS provider (Twilio, Vonage, etc.)
        // For now, just log the SMS

        Log::info('SMS notification', [
            'phone' => $phoneNumber,
            'message' => $message
        ]);

        // Example Twilio integration (commented out):
        /*
        try {
            $twilio = new \Twilio\Rest\Client(
                config('services.twilio.sid'),
                config('services.twilio.token')
            );

            $twilio->messages->create($phoneNumber, [
                'from' => config('services.twilio.from'),
                'body' => $message
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('SMS failed', ['error' => $e->getMessage()]);
            return false;
        }
        */

        return true;
    }

    /**
     * Get appointment reminder SMS text
     */
    protected function getAppointmentReminderSmsText(Appointment $appointment, int $hoursBefore): string
    {
        $date = $appointment->appointment_date->format('d/m/Y');
        $time = $appointment->appointment_time;
        $doctor = $appointment->doctor->user->name;

        return "Rappel: RDV avec Dr. {$doctor} le {$date} à {$time}. Cabinet MedCare - 01 23 45 67 89";
    }

    /**
     * Get appointment confirmation SMS text
     */
    protected function getAppointmentConfirmationSmsText(Appointment $appointment): string
    {
        $date = $appointment->appointment_date->format('d/m/Y');
        $time = $appointment->appointment_time;

        return "RDV confirmé le {$date} à {$time}. Cabinet MedCare - 123 Ave de la Santé, Paris";
    }

    /**
     * Get appointment cancellation SMS text
     */
    protected function getAppointmentCancellationSmsText(Appointment $appointment, string $reason): string
    {
        $date = $appointment->appointment_date->format('d/m/Y');
        $time = $appointment->appointment_time;

        $text = "Votre RDV du {$date} à {$time} a été annulé.";

        if ($reason) {
            $text .= " Raison: {$reason}";
        }

        $text .= " Contactez-nous pour reprogrammer: 01 23 45 67 89";

        return $text;
    }

    /**
     * Send bulk notifications to multiple users
     *
     * @param array $users
     * @param string $subject
     * @param string $message
     * @return array
     */
    public function sendBulkNotification(array $users, string $subject, string $message): array
    {
        $results = [
            'success' => 0,
            'failed' => 0,
            'errors' => []
        ];

        foreach ($users as $user) {
            try {
                if ($user->email) {
                    Mail::to($user->email)->send(
                        new \App\Mail\BulkNotificationMail($subject, $message)
                    );
                    $results['success']++;
                }
            } catch (\Exception $e) {
                $results['failed']++;
                $results['errors'][] = [
                    'user_id' => $user->id,
                    'error' => $e->getMessage()
                ];
            }
        }

        return $results;
    }
}
