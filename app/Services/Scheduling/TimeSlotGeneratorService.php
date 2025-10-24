<?php

namespace App\Services\Scheduling;

use App\Models\ClinicClosure;
use App\Models\ClinicOpeningHour;
use App\Models\ClinicSetting;
use App\Models\Doctor;
use App\Models\DoctorLeave;
use App\Models\DoctorSchedule;
use App\Models\DoctorWorkingHour;
use App\Models\Holiday;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TimeSlotGeneratorService
{
    /**
     * Generate time slots for all active doctors for the next N days
     */
    public function generateSlotsForPeriod(int $days = 90): array
    {
        $settings = ClinicSetting::get();
        $startDate = Carbon::today();
        $endDate = Carbon::today()->addDays($days);

        $stats = [
            'total_generated' => 0,
            'total_blocked' => 0,
            'doctors_processed' => 0,
            'errors' => [],
        ];

        $doctors = Doctor::query()
            ->with('schedule.workingHours')
            ->whereHas('user', fn ($q) => $q->whereNotNull('id'))
            ->get();

        foreach ($doctors as $doctor) {
            try {
                $result = $this->generateSlotsForDoctor($doctor, $startDate, $endDate);
                $stats['total_generated'] += $result['generated'];
                $stats['total_blocked'] += $result['blocked'];
                $stats['doctors_processed']++;
            } catch (\Exception $e) {
                $stats['errors'][] = "Doctor {$doctor->id}: {$e->getMessage()}";
                Log::error('Time slot generation failed for doctor', [
                    'doctor_id' => $doctor->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $stats;
    }

    /**
     * Generate time slots for a specific doctor
     */
    public function generateSlotsForDoctor(Doctor $doctor, Carbon $startDate, Carbon $endDate): array
    {
        $schedule = DoctorSchedule::getActiveForDoctor($doctor->id);

        if (! $schedule) {
            return ['generated' => 0, 'blocked' => 0];
        }

        $settings = ClinicSetting::get();
        $countryCode = $settings->country_code;

        $slotDuration = $schedule->getEffectiveSlotDuration();
        $bufferTime = $schedule->getEffectiveBufferTime();

        $generated = 0;
        $blocked = 0;

        // Get all holidays, closures, and leaves for the period
        $holidays = Holiday::getHolidaysInRange($startDate, $endDate, $countryCode);
        $closures = ClinicClosure::getClosuresInRange($startDate, $endDate);
        $leaves = DoctorLeave::getLeavesForDoctor($doctor->id, $startDate, $endDate);

        $period = CarbonPeriod::create($startDate, $endDate);

        DB::transaction(function () use ($period, $doctor, $schedule, $slotDuration, $bufferTime, $holidays, &$generated, &$blocked) {
            foreach ($period as $date) {
                $dayOfWeek = $date->dayOfWeek;

                // Skip if clinic doesn't allow weekend bookings and it's weekend
                if (! ClinicSetting::getSetting('allow_weekend_bookings', false) && in_array($dayOfWeek, [0, 6])) {
                    continue;
                }

                // Get working hours for this day
                if ($schedule->usesClinicHours()) {
                    $hours = ClinicOpeningHour::forDay($dayOfWeek);
                    if (! $hours || $hours->is_closed) {
                        continue;
                    }
                    $startTime = $hours->open_time;
                    $endTime = $hours->close_time;
                } else {
                    $workingHour = DoctorWorkingHour::forScheduleAndDay($schedule->id, $dayOfWeek);
                    if (! $workingHour || ! $workingHour->is_available) {
                        continue;
                    }
                    $startTime = $workingHour->start_time;
                    $endTime = $workingHour->end_time;
                }

                // Check if date is blocked
                $isBlocked = false;
                $blockReason = null;

                // Check holiday
                if ($holidays->contains(fn ($h) => $h->date->isSameDay($date))) {
                    $isBlocked = true;
                    $blockReason = 'Public Holiday';
                }

                // Check clinic closure
                if (! $isBlocked && ClinicClosure::isClosedOn($date)) {
                    $isBlocked = true;
                    $blockReason = 'Clinic Closed';
                }

                // Check doctor leave
                if (! $isBlocked && DoctorLeave::isDoctorOnLeave($doctor->id, $date)) {
                    $isBlocked = true;
                    $blockReason = 'Doctor on Leave';
                }

                // Generate slots for this day
                $currentTime = Carbon::parse($startTime);
                $dayEndTime = Carbon::parse($endTime);

                while ($currentTime->lt($dayEndTime)) {
                    $slotEnd = $currentTime->copy()->addMinutes($slotDuration);

                    if ($slotEnd->gt($dayEndTime)) {
                        break;
                    }

                    $slotDateTime = Carbon::parse($date->format('Y-m-d').' '.$currentTime->format('H:i:s'));

                    // Skip if slot is in the past
                    if ($slotDateTime->isPast()) {
                        $currentTime->addMinutes($slotDuration + $bufferTime);

                        continue;
                    }

                    // Check if slot already exists
                    $exists = TimeSlot::query()
                        ->where('doctor_id', $doctor->id)
                        ->where('date', $date->format('Y-m-d'))
                        ->where('start_time', $currentTime->format('H:i:s'))
                        ->exists();

                    if (! $exists) {
                        // Determine period (morning/afternoon/evening)
                        $hour = (int) $currentTime->format('H');
                        $period = $hour < 12 ? 'morning' : ($hour < 17 ? 'afternoon' : 'evening');

                        TimeSlot::create([
                            'doctor_id' => $doctor->id,
                            'date' => $date->format('Y-m-d'),
                            'start_time' => $currentTime->format('H:i:s'),
                            'end_time' => $slotEnd->format('H:i:s'),
                            'day_of_week' => $date->format('l'), // Monday, Tuesday, etc.
                            'period' => $period,
                            'is_available' => ! $isBlocked,
                            'generation_source' => 'auto',
                            'generated_at' => now(),
                            'is_blocked' => $isBlocked,
                            'blocked_reason' => $blockReason,
                        ]);

                        if ($isBlocked) {
                            $blocked++;
                        } else {
                            $generated++;
                        }
                    }

                    $currentTime->addMinutes($slotDuration + $bufferTime);
                }
            }
        });

        return [
            'generated' => $generated,
            'blocked' => $blocked,
        ];
    }

    /**
     * Regenerate slots (delete old auto-generated, create new)
     */
    public function regenerateSlots(int $days = 90): array
    {
        // Delete old auto-generated slots that are in the future
        $deleted = TimeSlot::query()
            ->where('generation_source', 'auto')
            ->where('date', '>=', Carbon::today())
            ->whereDoesntHave('appointment')
            ->delete();

        Log::info('Deleted old auto-generated slots', ['count' => $deleted]);

        // Generate new slots
        return $this->generateSlotsForPeriod($days);
    }

    /**
     * Update blocked status for existing slots based on holidays, closures, leaves
     */
    public function updateBlockedSlots(): array
    {
        $settings = ClinicSetting::get();
        $countryCode = $settings->country_code;
        $endDate = Carbon::today()->addDays($settings->advance_booking_days);

        $holidays = Holiday::getUpcoming($settings->advance_booking_days, $countryCode);
        $closures = ClinicClosure::getUpcoming($settings->advance_booking_days);

        $updated = 0;

        // Block slots on holidays
        foreach ($holidays as $holiday) {
            $count = TimeSlot::query()
                ->where('date', $holiday->date)
                ->where('is_blocked', false)
                ->whereDoesntHave('appointment')
                ->update([
                    'is_blocked' => true,
                    'is_available' => false,
                    'blocked_reason' => "Public Holiday: {$holiday->name}",
                ]);

            $updated += $count;
        }

        // Block slots during closures
        foreach ($closures as $closure) {
            $period = CarbonPeriod::create($closure->start_date, $closure->end_date);

            foreach ($period as $date) {
                $count = TimeSlot::query()
                    ->where('date', $date->format('Y-m-d'))
                    ->where('is_blocked', false)
                    ->whereDoesntHave('appointment')
                    ->update([
                        'is_blocked' => true,
                        'is_available' => false,
                        'blocked_reason' => "Clinic Closed: {$closure->title}",
                    ]);

                $updated += $count;
            }
        }

        // Block slots for doctors on leave
        $doctors = Doctor::all();
        foreach ($doctors as $doctor) {
            $leaves = DoctorLeave::getLeavesForDoctor(
                $doctor->id,
                Carbon::today(),
                $endDate
            )->where('status', 'approved');

            foreach ($leaves as $leave) {
                $period = CarbonPeriod::create($leave->start_date, $leave->end_date);

                foreach ($period as $date) {
                    $count = TimeSlot::query()
                        ->where('doctor_id', $doctor->id)
                        ->where('date', $date->format('Y-m-d'))
                        ->where('is_blocked', false)
                        ->whereDoesntHave('appointment')
                        ->update([
                            'is_blocked' => true,
                            'is_available' => false,
                            'blocked_reason' => "Doctor on Leave: {$leave->title}",
                        ]);

                    $updated += $count;
                }
            }
        }

        return [
            'updated' => $updated,
        ];
    }

    /**
     * Clean up old slots (past dates)
     */
    public function cleanupOldSlots(int $daysToKeep = 30): int
    {
        $cutoffDate = Carbon::today()->subDays($daysToKeep);

        return TimeSlot::query()
            ->where('date', '<', $cutoffDate)
            ->whereDoesntHave('appointment')
            ->delete();
    }
}
