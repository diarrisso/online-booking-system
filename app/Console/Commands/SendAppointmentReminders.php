<?php

namespace App\Console\Commands;

use App\Mail\AppointmentReminderMail;
use App\Models\Appointment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendAppointmentReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'appointments:send-reminders {--days=1 : Days before appointment}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send appointment reminder emails to patients';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $daysAhead = $this->option('days');
        $targetDate = now()->addDays($daysAhead)->toDateString();

        $this->info("Sending reminders for appointments on {$targetDate} ({$daysAhead} day(s) ahead)");

        // Get confirmed appointments for target date
        $appointments = Appointment::with(['patient', 'appointmentType', 'timeSlot', 'user'])
            ->whereDate('appointment_date', $targetDate)
            ->whereIn('status', ['bestätigt', 'ausstehend'])
            ->get();

        if ($appointments->isEmpty()) {
            $this->info('No appointments found for reminder.');
            return Command::SUCCESS;
        }

        $sent = 0;
        $failed = 0;

        foreach ($appointments as $appointment) {
            try {
                $patient = $appointment->patient;
                $email = $patient->email ?? $appointment->user->email;

                if (!$email) {
                    $this->warn("No email found for appointment #{$appointment->id}");
                    $failed++;
                    continue;
                }

                Mail::to($email)->send(new AppointmentReminderMail($appointment, $daysAhead));

                $this->info("✓ Reminder sent to {$email} for appointment #{$appointment->id}");

                Log::info('Appointment reminder sent', [
                    'appointment_id' => $appointment->id,
                    'patient_email' => $email,
                    'days_until' => $daysAhead
                ]);

                $sent++;

            } catch (\Exception $e) {
                $this->error("✗ Failed to send reminder for appointment #{$appointment->id}: {$e->getMessage()}");

                Log::error('Failed to send appointment reminder', [
                    'appointment_id' => $appointment->id,
                    'error' => $e->getMessage()
                ]);

                $failed++;
            }
        }

        $this->newLine();
        $this->info("Summary: {$sent} sent, {$failed} failed out of {$appointments->count()} total");

        Log::info('Appointment reminders batch completed', [
            'sent' => $sent,
            'failed' => $failed,
            'total' => $appointments->count(),
            'target_date' => $targetDate
        ]);

        return Command::SUCCESS;
    }
}
