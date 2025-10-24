<?php

namespace App\Services\Scheduling;

use App\Models\ClinicOpeningHour;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\DoctorWorkingHour;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DoctorScheduleService
{
    /**
     * Create a schedule for a doctor
     */
    public function createSchedule(
        Doctor $doctor,
        bool $useClinicHours = true,
        ?int $slotDuration = null,
        ?int $bufferTime = null,
        array $workingHours = []
    ): DoctorSchedule {
        return DB::transaction(function () use ($doctor, $useClinicHours, $slotDuration, $bufferTime, $workingHours) {
            // Deactivate any existing active schedules
            DoctorSchedule::query()
                ->where('doctor_id', $doctor->id)
                ->where('is_active', true)
                ->update(['is_active' => false]);

            // Create new schedule
            $schedule = DoctorSchedule::create([
                'doctor_id' => $doctor->id,
                'use_clinic_hours' => $useClinicHours,
                'slot_duration' => $slotDuration,
                'buffer_time' => $bufferTime,
                'is_active' => true,
            ]);

            // Create working hours if provided
            if (! empty($workingHours)) {
                foreach ($workingHours as $hours) {
                    DoctorWorkingHour::create([
                        'doctor_schedule_id' => $schedule->id,
                        'day_of_week' => $hours['day_of_week'],
                        'start_time' => $hours['start_time'],
                        'end_time' => $hours['end_time'],
                        'is_available' => $hours['is_available'] ?? true,
                    ]);
                }
            }

            Log::info('Doctor schedule created', [
                'doctor_id' => $doctor->id,
                'schedule_id' => $schedule->id,
                'use_clinic_hours' => $useClinicHours,
            ]);

            return $schedule->load('workingHours');
        });
    }

    /**
     * Update a doctor's schedule
     */
    public function updateSchedule(
        DoctorSchedule $schedule,
        array $data,
        ?array $workingHours = null
    ): DoctorSchedule {
        return DB::transaction(function () use ($schedule, $data, $workingHours) {
            $schedule->update($data);

            // Update working hours if provided
            if ($workingHours !== null) {
                // Delete existing working hours
                $schedule->workingHours()->delete();

                // Create new working hours
                foreach ($workingHours as $hours) {
                    DoctorWorkingHour::create([
                        'doctor_schedule_id' => $schedule->id,
                        'day_of_week' => $hours['day_of_week'],
                        'start_time' => $hours['start_time'],
                        'end_time' => $hours['end_time'],
                        'is_available' => $hours['is_available'] ?? true,
                    ]);
                }
            }

            Log::info('Doctor schedule updated', [
                'schedule_id' => $schedule->id,
                'doctor_id' => $schedule->doctor_id,
            ]);

            return $schedule->fresh()->load('workingHours');
        });
    }

    /**
     * Copy clinic opening hours to a doctor's schedule
     */
    public function copyClinicHoursToDoctor(Doctor $doctor): DoctorSchedule
    {
        $clinicHours = ClinicOpeningHour::getAllSorted();

        $workingHours = $clinicHours->map(function ($hours) {
            return [
                'day_of_week' => $hours->day_of_week,
                'start_time' => $hours->open_time->format('H:i:s'),
                'end_time' => $hours->close_time->format('H:i:s'),
                'is_available' => ! $hours->is_closed,
            ];
        })->toArray();

        return $this->createSchedule(
            doctor: $doctor,
            useClinicHours: false,
            workingHours: $workingHours
        );
    }

    /**
     * Get available time slots for a doctor on a specific date
     */
    public function getAvailableSlots(Doctor $doctor, Carbon $date): array
    {
        $schedule = DoctorSchedule::getActiveForDoctor($doctor->id);

        if (! $schedule) {
            return [];
        }

        $dayOfWeek = $date->dayOfWeek;

        // Get working hours for this day
        if ($schedule->usesClinicHours()) {
            $hours = ClinicOpeningHour::forDay($dayOfWeek);
            if (! $hours || $hours->is_closed) {
                return [];
            }
            $startTime = $hours->open_time;
            $endTime = $hours->close_time;
        } else {
            $workingHour = DoctorWorkingHour::forScheduleAndDay($schedule->id, $dayOfWeek);
            if (! $workingHour || ! $workingHour->is_available) {
                return [];
            }
            $startTime = $workingHour->start_time;
            $endTime = $workingHour->end_time;
        }

        $slotDuration = $schedule->getEffectiveSlotDuration();
        $bufferTime = $schedule->getEffectiveBufferTime();

        $slots = [];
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

            $slots[] = [
                'start_time' => $currentTime->format('H:i'),
                'end_time' => $slotEnd->format('H:i'),
                'datetime' => $slotDateTime->toDateTimeString(),
            ];

            $currentTime->addMinutes($slotDuration + $bufferTime);
        }

        return $slots;
    }

    /**
     * Get doctor's working days
     */
    public function getWorkingDays(Doctor $doctor): array
    {
        $schedule = DoctorSchedule::getActiveForDoctor($doctor->id);

        if (! $schedule) {
            return [];
        }

        if ($schedule->usesClinicHours()) {
            return ClinicOpeningHour::query()
                ->where('is_closed', false)
                ->pluck('day_of_week')
                ->toArray();
        }

        return $schedule->workingHours()
            ->where('is_available', true)
            ->pluck('day_of_week')
            ->toArray();
    }

    /**
     * Check if doctor is working on a specific day
     */
    public function isWorkingOnDay(Doctor $doctor, int $dayOfWeek): bool
    {
        $schedule = DoctorSchedule::getActiveForDoctor($doctor->id);

        if (! $schedule) {
            return false;
        }

        if ($schedule->usesClinicHours()) {
            return ClinicOpeningHour::isOpenOnDay($dayOfWeek);
        }

        $workingHour = DoctorWorkingHour::forScheduleAndDay($schedule->id, $dayOfWeek);

        return $workingHour && $workingHour->is_available;
    }

    /**
     * Get all doctors with their schedules
     */
    public function getAllDoctorsWithSchedules(): \Illuminate\Database\Eloquent\Collection
    {
        return Doctor::query()
            ->with(['schedule.workingHours', 'user'])
            ->whereHas('user')
            ->get();
    }

    /**
     * Initialize default schedules for all doctors without schedules
     */
    public function initializeDefaultSchedules(): array
    {
        $doctors = Doctor::query()
            ->whereDoesntHave('schedule')
            ->get();

        $created = 0;

        foreach ($doctors as $doctor) {
            $this->createSchedule($doctor, useClinicHours: true);
            $created++;
        }

        return [
            'created' => $created,
        ];
    }

    /**
     * Validate schedule data
     */
    public function validateScheduleData(array $workingHours): array
    {
        $errors = [];

        foreach ($workingHours as $index => $hours) {
            // Validate day of week
            if (! isset($hours['day_of_week']) || $hours['day_of_week'] < 0 || $hours['day_of_week'] > 6) {
                $errors[] = "Invalid day_of_week at index {$index}";
            }

            // Validate times
            if (! isset($hours['start_time']) || ! isset($hours['end_time'])) {
                $errors[] = "Missing time fields at index {$index}";

                continue;
            }

            $start = Carbon::parse($hours['start_time']);
            $end = Carbon::parse($hours['end_time']);

            if ($end->lte($start)) {
                $errors[] = "End time must be after start time at index {$index}";
            }
        }

        return $errors;
    }
}
