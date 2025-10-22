<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\AppointmentType;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\TimeSlot;
use App\Models\VideoConference;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TwoWeeksAppointmentScenarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🗓️  Creating 2-week appointment scenarios...');

        DB::beginTransaction();

        try {
            // Get necessary data
            $doctors = Doctor::with('user')->take(5)->get();
            $patients = Patient::with('user')->take(20)->get();
            $appointmentTypes = AppointmentType::all();
            $insurances = \App\Models\Insurance::all();

            if ($doctors->isEmpty() || $patients->isEmpty() || $appointmentTypes->isEmpty()) {
                $this->command->error('❌ Not enough data. Please seed doctors, patients, and appointment types first.');

                return;
            }

            $startDate = Carbon::now();
            $endDate = $startDate->copy()->addWeeks(2);

            $this->command->info("📅 Creating appointments from {$startDate->format('Y-m-d')} to {$endDate->format('Y-m-d')}");

            // Statistics
            $totalAppointments = 0;
            $totalVideoConferences = 0;

            // Generate appointments for each day
            $currentDate = $startDate->copy();

            while ($currentDate->lte($endDate)) {
                // Skip weekends
                if ($currentDate->isWeekend()) {
                    $currentDate->addDay();

                    continue;
                }

                $this->command->line("Creating appointments for {$currentDate->format('l, Y-m-d')}...");

                // Each doctor has 5-8 appointments per day
                foreach ($doctors as $doctor) {
                    $appointmentsPerDay = rand(5, 8);

                    for ($i = 0; $i < $appointmentsPerDay; $i++) {
                        // Random time between 8:00 and 17:00
                        $hour = rand(8, 16);
                        $minute = rand(0, 1) * 30; // 00 or 30
                        $appointmentTime = $currentDate->copy()->setTime($hour, $minute);

                        // Create or find time slot
                        $timeSlot = TimeSlot::firstOrCreate([
                            'doctor_id' => $doctor->id,
                            'date' => $appointmentTime,
                            'start_time' => $appointmentTime->format('H:i:s'),
                        ], [
                            'end_time' => $appointmentTime->copy()->addMinutes(30)->format('H:i:s'),
                            'is_available' => false,
                            'day_of_week' => strtolower($appointmentTime->format('l')), // monday, tuesday, etc.
                        ]);

                        // Random patient
                        $patient = $patients->random();
                        $appointmentType = $appointmentTypes->random();
                        $insurance = $insurances->isNotEmpty() ? $insurances->random() : null;

                        // Determine status based on date
                        $status = $this->determineStatus($appointmentTime);

                        // Create appointment
                        $appointment = Appointment::create([
                            'patient_id' => $patient->id,
                            'user_id' => $patient->user_id,
                            'doctor_id' => $doctor->id,
                            'appointment_type_id' => $appointmentType->id,
                            'time_slot_id' => $timeSlot->id,
                            'appointment_date' => $appointmentTime->format('Y-m-d'),
                            'status' => $status,
                            'notes' => $this->generateNote($appointmentType),
                            'reason' => $appointmentType->name,
                            'insurance_id' => $insurance?->id,
                        ]);

                        $totalAppointments++;

                        // Mark slot as unavailable
                        $timeSlot->update(['is_available' => false]);

                        // 30% chance of having a video conference (only for future/confirmed appointments)
                        if (rand(0, 100) < 30 && in_array($status, ['bestätigt', 'ausstehend'])) {
                            $this->createVideoConference($appointment, $doctor, $patient, $appointmentTime);
                            $totalVideoConferences++;
                        }
                    }
                }

                $currentDate->addDay();
            }

            DB::commit();

            $this->command->info("✅ Successfully created {$totalAppointments} appointments");
            $this->command->info("🎥 Successfully created {$totalVideoConferences} video conferences");
            $this->command->info('✨ 2-week scenario seeding completed!');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('❌ Error: '.$e->getMessage());
            throw $e;
        }
    }

    /**
     * Determine appointment status based on date
     */
    private function determineStatus(Carbon $appointmentTime): string
    {
        $now = Carbon::now();

        if ($appointmentTime->isPast()) {
            // Past appointments: 90% completed, 10% cancelled
            return rand(0, 100) < 90 ? 'abgeschlossen' : 'cancelled';
        } elseif ($appointmentTime->isFuture()) {
            // Future appointments: 80% confirmed, 15% pending, 5% cancelled
            $rand = rand(0, 100);
            if ($rand < 80) {
                return 'bestätigt';
            } elseif ($rand < 95) {
                return 'ausstehend';
            } else {
                return 'cancelled';
            }
        }

        return 'bestätigt';
    }

    /**
     * Generate a note based on appointment type
     */
    private function generateNote(AppointmentType $type): ?string
    {
        $notes = [
            'Consultation générale' => [
                'Patient se plaint de maux de tête récurrents',
                'Suivi de routine',
                'Demande de renouvellement d\'ordonnance',
                'Fatigue chronique',
            ],
            'Contrôle de routine' => [
                'Contrôle annuel',
                'Bilan de santé complet demandé',
                'Suivi post-opératoire',
            ],
            'Urgence' => [
                'Douleur aiguë abdominale',
                'Fièvre élevée depuis 2 jours',
                'Blessure suite à une chute',
            ],
            'Vaccination' => [
                'Rappel vaccin tétanos',
                'Vaccination grippe saisonnière',
                'Préparation voyage international',
            ],
        ];

        // Return random note or null (50% chance)
        if (rand(0, 1) === 0) {
            $typeNotes = $notes[$type->name] ?? ['Rendez-vous standard'];

            return $typeNotes[array_rand($typeNotes)];
        }

        return null;
    }

    /**
     * Create a video conference for an appointment
     */
    private function createVideoConference(Appointment $appointment, Doctor $doctor, Patient $patient, Carbon $appointmentTime): void
    {
        // Video conferences are scheduled 15 minutes before appointment
        $scheduledTime = $appointmentTime->copy()->subMinutes(15);

        // Determine status
        $now = Carbon::now();
        if ($scheduledTime->isPast()) {
            $status = 'completed';
            $startedAt = $scheduledTime;
            $endedAt = $scheduledTime->copy()->addMinutes(rand(20, 45));
        } elseif ($scheduledTime->diffInMinutes($now, false) < 15 && $scheduledTime->diffInMinutes($now, false) > -15) {
            $status = 'active';
            $startedAt = $now->copy()->subMinutes(5);
            $endedAt = null;
        } else {
            $status = 'scheduled';
            $startedAt = null;
            $endedAt = null;
        }

        $videoConference = VideoConference::create([
            'appointment_id' => $appointment->id,
            'host_id' => $doctor->user_id,
            'patient_id' => $patient->id,
            'scheduled_at' => $scheduledTime,
            'started_at' => $startedAt,
            'ended_at' => $endedAt,
            'duration_minutes' => $endedAt ? $startedAt->diffInMinutes($endedAt) : null,
            'status' => $status,
            'meeting_id' => 'meet_'.uniqid(),
            'meeting_link' => url('/video-conferences/'.uniqid()),
            'notes' => $status === 'completed' ? 'Consultation vidéo effectuée avec succès' : null,
        ]);
    }
}
