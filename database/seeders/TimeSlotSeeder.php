<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\TimeSlot;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Random\RandomException;

class TimeSlotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * @throws RandomException
     */
    public function run(): void
    {

        $doctors = Doctor::all();

        if ($doctors->isEmpty()) {
            $this->command->info('No available DoctorSeeder.');
            return;
        }

        $config = [
            'start_hour' => 8,
            'end_hour' => 17,
            'interval' => 10,
            'max_slots' => 100,
            'slots_per_day' => random_int(2, 3),
            'period_months' => 3
        ];

        $dayTranslations = [
            'Monday' => 'Montag',
            'Tuesday' => 'Dienstag',
            'Wednesday' => 'Mittwoch',
            'Thursday' => 'Donnerstag',
            'Friday' => 'Freitag',
        ];

        $timeSlots = [];
        $slotCount = 0;
        $startDate = Carbon::today();
        $endDate = Carbon::today()->addMonths($config['period_months']);

        foreach ($doctors as $doctor) {
            for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
                $dayName = $date->format('l');

                if (!isset($dayTranslations[$dayName])) continue;

                $this->generateDailySlots(
                    $doctor->id,
                    $date,
                    $dayTranslations[$dayName],
                    $config,
                    $timeSlots,
                    $slotCount
                );

                if ($slotCount >= $config['max_slots']) break 2;
            }
        }

        TimeSlot::insert($timeSlots);
        $this->command->info("Create {$slotCount} .");
    }

    private function generateDailySlots(
        int $doctorId,
        Carbon $date,
        string $dayName,
        array $config,
        array &$timeSlots,
        int &$slotCount
    ): void {
        $possibleSlots = [];
        $currentTime = $date->copy()->setTime($config['start_hour'], 0);

        while ($currentTime->lt($date->copy()->setTime($config['end_hour'], 0))) {

            if ($currentTime->hour === 12) {
                $currentTime->addHour();
                continue;
            }

            $possibleSlots[] = $currentTime->copy();
            $currentTime->addMinutes($config['interval']);
        }

        shuffle($possibleSlots);
        $selectedSlots = array_slice($possibleSlots, 0, min($config['slots_per_day'], count($possibleSlots)));

        foreach ($selectedSlots as $slot) {

            if ($slotCount >= $config['max_slots']) {
                return;
            }

            $timeSlots[] = [
                'doctor_id' => $doctorId,
                'date' => $date->toDateString(),
                'start_time' => $slot->format('H:i:s'),
                'end_time' => $slot->copy()->addMinutes($config['interval'])->format('H:i:s'),
                'day_of_week' => $dayName,
                'is_available' => true,
                'period' => $slot->hour < 12 ? 'Vormittag' : 'Nachmittag',
            ];

            $slotCount++;
        }
    }
}
