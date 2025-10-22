<?php

namespace App\Jobs;

use App\Models\Appointment;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendAppointmentReminders implements ShouldQueue
{
    use Queueable;

    protected $hoursBefore;

    /**
     * Create a new job instance.
     */
    public function __construct(int $hoursBefore = 24)
    {
        $this->hoursBefore = $hoursBefore;
    }

    /**
     * Execute the job.
     */
    public function handle(NotificationService $notificationService): void
    {
        // Get appointments that need reminders
        $targetTime = Carbon::now()->addHours($this->hoursBefore);

        $appointments = Appointment::with(['patient.user', 'doctor.user', 'timeSlot'])
            ->where('status', 'confirmed')
            ->whereDate('appointment_date', $targetTime->toDateString())
            ->whereHas('timeSlot', function ($query) use ($targetTime) {
                $query->whereTime('start_time', '>=', $targetTime->subHour()->toTimeString())
                    ->whereTime('start_time', '<=', $targetTime->addHour()->toTimeString());
            })
            ->whereNull('reminder_sent_at') // Only send once
            ->get();

        $sentCount = 0;
        $failedCount = 0;

        foreach ($appointments as $appointment) {
            try {
                if ($notificationService->sendAppointmentReminder($appointment, $this->hoursBefore)) {
                    // Mark reminder as sent
                    $appointment->update([
                        'reminder_sent_at' => now(),
                    ]);
                    $sentCount++;
                } else {
                    $failedCount++;
                }
            } catch (\Exception $e) {
                Log::error('Failed to send appointment reminder in job', [
                    'appointment_id' => $appointment->id,
                    'error' => $e->getMessage(),
                ]);
                $failedCount++;
            }
        }

        Log::info('Appointment reminders job completed', [
            'hours_before' => $this->hoursBefore,
            'sent' => $sentCount,
            'failed' => $failedCount,
            'total' => $appointments->count(),
        ]);
    }

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 3;

    /**
     * The number of seconds to wait before retrying the job.
     *
     * @var int
     */
    public $backoff = 60;
}
