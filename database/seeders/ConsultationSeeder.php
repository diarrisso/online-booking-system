<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConsultationSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creating consultations...');

        // Get completed appointments
        $completedAppointments = Appointment::where('status', 'completed')
            ->with(['patient', 'timeSlot.doctor'])
            ->limit(30)
            ->get();

        if ($completedAppointments->isEmpty()) {
            $this->command->warn('No completed appointments found. Creating consultations anyway...');
            $completedAppointments = Appointment::with(['patient', 'timeSlot.doctor'])->limit(10)->get();
        }

        $statuses = ['in_progress', 'completed', 'cancelled'];
        $count = 0;

        foreach ($completedAppointments as $appointment) {
            try {
                if (!$appointment->patient || !$appointment->timeSlot?->doctor) {
                    continue;
                }

                $status = fake()->randomElement($statuses);
                $startedAt = now()->subDays(rand(1, 30));

                $completedAt = null;
                $durationMinutes = null;

                if ($status === 'completed') {
                    $durationMinutes = rand(15, 60);
                    $completedAt = $startedAt->copy()->addMinutes($durationMinutes);
                }

                Consultation::create([
                    'appointment_id' => $appointment->id,
                    'doctor_id' => $appointment->timeSlot->doctor->id,
                    'patient_id' => $appointment->patient->id,
                    'chief_complaint' => fake()->sentence(10),
                    'symptoms' => fake()->paragraph(3),
                    'diagnosis' => $status === 'completed' ? fake()->sentence(8) : null,
                    'treatment_plan' => $status === 'completed' ? fake()->paragraph(2) : null,
                    'notes' => fake()->optional()->paragraph(),
                    'prescriptions_notes' => $status === 'completed' ? fake()->optional()->sentence() : null,
                    'follow_up_notes' => $status === 'completed' ? fake()->optional()->sentence() : null,
                    'next_appointment_date' => fake()->optional(0.3)->dateTimeBetween('+1 week', '+3 months'),
                    'vital_signs' => [
                        'temperature' => round(36 + (rand(0, 20) / 10), 1),
                        'blood_pressure' => rand(110, 140) . '/' . rand(70, 90),
                        'heart_rate' => rand(60, 100),
                        'respiratory_rate' => rand(12, 20),
                        'oxygen_saturation' => rand(95, 100),
                    ],
                    'started_at' => $startedAt,
                    'completed_at' => $completedAt,
                    'duration_minutes' => $durationMinutes,
                    'status' => $status,
                ]);

                $count++;
            } catch (\Exception $e) {
                $this->command->error("Error creating consultation: {$e->getMessage()}");
            }
        }

        $this->command->info("✓ Created {$count} consultations");
    }
}
