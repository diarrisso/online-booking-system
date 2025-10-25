<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class October2025TimeSlotsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Creates available time slots for all doctors in October 2025
     */
    public function run(): void
    {
        $this->command->info('🔄 Creating time slots for October 2025...');

        // Get all active doctors
        $doctors = Doctor::with('user')->get();

        if ($doctors->isEmpty()) {
            $this->command->warn('⚠️  No doctors found. Please seed doctors first.');

            return;
        }

        // October 2025: 1st to 31st
        $startDate = Carbon::create(2025, 10, 1);
        $endDate = Carbon::create(2025, 10, 31);

        $totalSlots = 0;

        // Working hours configuration
        $morningStart = '08:00';
        $morningEnd = '12:00';
        $afternoonStart = '14:00';
        $afternoonEnd = '18:00';
        $slotDuration = 30; // minutes per appointment

        foreach ($doctors as $doctor) {
            $doctorSlots = 0;
            $currentDate = $startDate->copy();

            while ($currentDate->lte($endDate)) {
                $dayOfWeek = $currentDate->dayOfWeek; // 0 (Sunday) to 6 (Saturday)

                // Skip weekends (Saturday=6, Sunday=0)
                if ($dayOfWeek === 0 || $dayOfWeek === 6) {
                    $currentDate->addDay();

                    continue;
                }

                // Generate morning slots
                $morningSlots = $this->generateSlotsForPeriod(
                    $doctor->id,
                    $currentDate,
                    $morningStart,
                    $morningEnd,
                    $slotDuration
                );
                $doctorSlots += count($morningSlots);

                // Generate afternoon slots
                $afternoonSlots = $this->generateSlotsForPeriod(
                    $doctor->id,
                    $currentDate,
                    $afternoonStart,
                    $afternoonEnd,
                    $slotDuration
                );
                $doctorSlots += count($afternoonSlots);

                // Insert slots
                TimeSlot::insert(array_merge($morningSlots, $afternoonSlots));

                $currentDate->addDay();
            }

            $totalSlots += $doctorSlots;
            $this->command->info("   ✓ Dr. {$doctor->user->name}: {$doctorSlots} slots created");
        }

        $this->command->info("✅ Total: {$totalSlots} time slots created for October 2025");
    }

    /**
     * Generate time slots for a specific period (morning or afternoon)
     */
    private function generateSlotsForPeriod(
        int $doctorId,
        Carbon $date,
        string $startTime,
        string $endTime,
        int $duration
    ): array {
        $slots = [];
        $currentTime = Carbon::parse($date->format('Y-m-d').' '.$startTime);
        $endTimestamp = Carbon::parse($date->format('Y-m-d').' '.$endTime);

        while ($currentTime->lt($endTimestamp)) {
            $slotEnd = $currentTime->copy()->addMinutes($duration);

            if ($slotEnd->lte($endTimestamp)) {
                $slots[] = [
                    'doctor_id' => $doctorId,
                    'date' => $date->format('Y-m-d'),
                    'start_time' => $currentTime->format('H:i:s'),
                    'end_time' => $slotEnd->format('H:i:s'),
                    'day_of_week' => $date->dayOfWeek,
                    'is_available' => true,
                    'generation_source' => 'auto',
                    'generated_at' => now(),
                    'is_blocked' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            $currentTime->addMinutes($duration);
        }

        return $slots;
    }
}
