<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class TimeSlotsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer tous les médecins
        $doctors = Doctor::all();

        if ($doctors->isEmpty()) {
            $this->command->error('❌ Aucun médecin trouvé. Veuillez d\'abord créer des médecins.');
            return;
        }

        // Générer des créneaux horaires pour les 60 prochains jours
        $startDate = Carbon::now();
        $endDate = Carbon::now()->addDays(60);

        // Horaires de travail: 8h00 - 18h00
        $workingHours = [
            ['start' => '08:00', 'end' => '08:30'],
            ['start' => '08:30', 'end' => '09:00'],
            ['start' => '09:00', 'end' => '09:30'],
            ['start' => '09:30', 'end' => '10:00'],
            ['start' => '10:00', 'end' => '10:30'],
            ['start' => '10:30', 'end' => '11:00'],
            ['start' => '11:00', 'end' => '11:30'],
            ['start' => '11:30', 'end' => '12:00'],
            // Pause déjeuner 12h-14h
            ['start' => '14:00', 'end' => '14:30'],
            ['start' => '14:30', 'end' => '15:00'],
            ['start' => '15:00', 'end' => '15:30'],
            ['start' => '15:30', 'end' => '16:00'],
            ['start' => '16:00', 'end' => '16:30'],
            ['start' => '16:30', 'end' => '17:00'],
            ['start' => '17:00', 'end' => '17:30'],
            ['start' => '17:30', 'end' => '18:00'],
        ];

        $slotsCreated = 0;

        // Parcourir chaque jour
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            // Ignorer les weekends (samedi = 6, dimanche = 0)
            if ($date->dayOfWeek === 0 || $date->dayOfWeek === 6) {
                continue;
            }

            // Créer des créneaux pour chaque médecin
            foreach ($doctors as $doctor) {
                foreach ($workingHours as $slot) {
                    TimeSlot::firstOrCreate([
                        'doctor_id' => $doctor->id,
                        'date' => $date->format('Y-m-d'),
                        'start_time' => $slot['start'],
                        'end_time' => $slot['end'],
                    ], [
                        'day_of_week' => $date->dayOfWeek, // 0=Dimanche, 1=Lundi, ..., 6=Samedi
                        'is_available' => true,
                    ]);
                    $slotsCreated++;
                }
            }
        }

        $this->command->info("✅ {$slotsCreated} créneaux horaires créés avec succès !");
        $this->command->info("📅 Du {$startDate->format('d/m/Y')} au {$endDate->format('d/m/Y')}");
        $this->command->info("⏰ Horaires: 8h00-12h00 et 14h00-18h00 (du lundi au vendredi)");
    }
}
