<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use App\Models\VideoConference;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class VideoConferenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get doctors and patients
        $doctors = User::whereHas('roles', function ($query) {
            $query->where('name', 'doctor');
        })->get();
        $patients = Patient::get();

        if ($doctors->isEmpty() || $patients->isEmpty()) {
            $this->command->warn('No doctors or patients found. Skipping video conference seeding.');

            return;
        }

        // Create scheduled conferences (upcoming)
        foreach (range(1, 15) as $index) {
            $doctor = $doctors->random();
            $patient = $patients->random();

            VideoConference::factory()->scheduled()->create([
                'host_id' => $doctor->id,
                'patient_id' => $patient->id,
                'scheduled_at' => now()->addDays(rand(1, 30))->setHour(rand(8, 17))->setMinute([0, 15, 30, 45][rand(0, 3)]),
                'notes' => 'Consultation de suivi - '.$patient->user->name,
            ]);
        }

        // Create scheduled conferences for today
        foreach (range(1, 5) as $index) {
            $doctor = $doctors->random();
            $patient = $patients->random();

            VideoConference::factory()->today()->create([
                'host_id' => $doctor->id,
                'patient_id' => $patient->id,
                'status' => 'scheduled',
                'notes' => 'Téléconsultation programmée',
            ]);
        }

        // Create active conferences (currently in progress)
        foreach (range(1, 3) as $index) {
            $doctor = $doctors->random();
            $patient = $patients->random();

            VideoConference::factory()->active()->create([
                'host_id' => $doctor->id,
                'patient_id' => $patient->id,
                'scheduled_at' => now()->subMinutes(rand(5, 30)),
                'notes' => 'Consultation en cours',
            ]);
        }

        // Create completed conferences with various durations
        foreach (range(1, 20) as $index) {
            $doctor = $doctors->random();
            $patient = $patients->random();

            VideoConference::factory()->completed()->create([
                'host_id' => $doctor->id,
                'patient_id' => $patient->id,
                'scheduled_at' => now()->subDays(rand(1, 30)),
                'notes' => 'Consultation terminée - Diagnostic effectué',
            ]);
        }

        // Create some cancelled conferences
        foreach (range(1, 7) as $index) {
            $doctor = $doctors->random();
            $patient = $patients->random();

            VideoConference::factory()->cancelled()->create([
                'host_id' => $doctor->id,
                'patient_id' => $patient->id,
                'scheduled_at' => now()->subDays(rand(1, 15)),
                'notes' => 'Annulée par le patient - Report demandé',
            ]);
        }

        // Create some conferences linked to appointments
        $appointments = Appointment::with(['doctor.user', 'patient'])->limit(10)->get();
        if ($appointments->isNotEmpty()) {
            foreach ($appointments as $appointment) {
                // Skip if doctor, patient, or appointment data is missing
                if (! $appointment->doctor || ! $appointment->doctor->user || ! $appointment->patient) {
                    continue;
                }

                if (! $appointment->appointment_date || ! $appointment->appointment_time) {
                    continue;
                }

                $doctor = $appointment->doctor->user;
                $patient = $appointment->patient;

                // Combine appointment_date and appointment_time for scheduled_at
                $scheduledAt = Carbon::parse($appointment->appointment_date)
                    ->setTimeFromTimeString($appointment->appointment_time);

                VideoConference::factory()->scheduled()->create([
                    'appointment_id' => $appointment->id,
                    'host_id' => $doctor->id,
                    'patient_id' => $patient->id,
                    'scheduled_at' => $scheduledAt,
                    'notes' => 'Conférence liée au rendez-vous #'.$appointment->id,
                ]);
            }
        }

        $this->command->info('Video conferences seeded successfully!');
    }
}
