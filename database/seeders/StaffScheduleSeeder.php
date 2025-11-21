<?php

namespace Database\Seeders;

use App\Models\Staff;
use App\Models\StaffSchedule;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class StaffScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $staff = Staff::all();

        if ($staff->isEmpty()) {
            $this->command->warn('No staff found. Please run StaffSeeder first.');

            return;
        }

        // Generate schedules for the next 4 weeks
        $startDate = Carbon::now()->startOfWeek();
        $endDate = Carbon::now()->addWeeks(4)->endOfWeek();

        $shiftTypes = [
            'morning' => ['start' => '06:00', 'end' => '14:00', 'break_start' => '10:00', 'break_end' => '10:30'],
            'afternoon' => ['start' => '14:00', 'end' => '22:00', 'break_start' => '18:00', 'break_end' => '18:30'],
            'night' => ['start' => '22:00', 'end' => '06:00', 'break_start' => '02:00', 'break_end' => '02:30'],
            'full_day' => ['start' => '08:00', 'end' => '17:00', 'break_start' => '12:00', 'break_end' => '13:00'],
        ];

        $locations = ['Cabinet Principal', 'Annexe', 'Urgences', 'Consultation'];
        $statuses = ['scheduled', 'completed', 'cancelled', 'no_show'];

        foreach ($staff as $member) {
            $currentDate = $startDate->copy();

            while ($currentDate <= $endDate) {
                // Skip weekends randomly (30% chance)
                if ($currentDate->isWeekend() && rand(1, 100) > 30) {
                    $currentDate->addDay();

                    continue;
                }

                // 80% chance to have a schedule for each day
                if (rand(1, 100) <= 80) {
                    $shiftType = array_rand($shiftTypes);
                    $shift = $shiftTypes[$shiftType];

                    // Determine status based on date
                    if ($currentDate->isPast()) {
                        $status = rand(1, 100) <= 90 ? 'completed' : (rand(1, 2) === 1 ? 'cancelled' : 'no_show');
                    } else {
                        $status = 'scheduled';
                    }

                    // Use updateOrCreate to avoid duplicate constraint violation
                    StaffSchedule::updateOrCreate(
                        [
                            'staff_id' => $member->id,
                            'date' => $currentDate->toDateString(),
                            'start_time' => $shift['start'],
                        ],
                        [
                            'end_time' => $shift['end'],
                            'break_start' => $shift['break_start'],
                            'break_end' => $shift['break_end'],
                            'shift_type' => $shiftType,
                            'location' => $locations[array_rand($locations)],
                            'notes' => rand(1, 100) <= 20 ? $this->getRandomNote() : null,
                            'status' => $status,
                        ]
                    );
                }

                $currentDate->addDay();
            }
        }

        $count = StaffSchedule::count();
        $this->command->info("Created {$count} staff schedules.");
    }

    /**
     * Get a random note for the schedule
     */
    private function getRandomNote(): string
    {
        $notes = [
            'Formation continue',
            'Réunion d\'équipe à 9h',
            'Remplacement Dr. Martin',
            'Inventaire prévu',
            'Consultation spéciale',
            'Garde de nuit',
            'Astreinte téléphonique',
            'Accueil nouveaux patients',
        ];

        return $notes[array_rand($notes)];
    }
}
