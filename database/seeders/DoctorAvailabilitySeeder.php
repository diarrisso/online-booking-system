<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DoctorAvailabilitySeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creating doctor availabilities...');

        $doctors = \App\Models\Doctor::all();
        $count = 0;

        foreach ($doctors as $doctor) {
            // Créer des disponibilités régulières (lundi-vendredi 9h-17h)
            \App\Models\DoctorAvailability::create([
                'doctor_id' => $doctor->id,
                'type' => 'blocked_slot', // Valid enum value for reserved consultation hours
                'start_date' => now()->toDateString(),
                'end_date' => now()->addMonths(6)->toDateString(),
                'start_time' => '09:00:00',
                'end_time' => '17:00:00',
                'all_day' => false,
                'is_recurring' => true,
                'recurrence_pattern' => 'weekly',
                'recurrence_days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'title' => 'Horaires de consultation standards',
                'reason' => 'Créneaux réservés pour les consultations',
                'status' => 'approved',
                'created_by' => $doctor->user_id,
            ]);

            // Ajouter quelques congés
            if (rand(0, 1)) {
                \App\Models\DoctorAvailability::create([
                    'doctor_id' => $doctor->id,
                    'type' => 'vacation',
                    'start_date' => now()->addWeeks(rand(2, 8))->toDateString(),
                    'end_date' => now()->addWeeks(rand(2, 8))->addDays(rand(3, 14))->toDateString(),
                    'all_day' => true,
                    'is_recurring' => false,
                    'title' => 'Congés annuels',
                    'reason' => 'Vacances',
                    'notify_patients' => true,
                    'existing_appointments_action' => 'reschedule',
                    'status' => 'approved',
                    'created_by' => $doctor->user_id,
                ]);
            }

            $count += 2;
        }

        $this->command->info("✓ Created {$count} doctor availabilities");
    }
}
