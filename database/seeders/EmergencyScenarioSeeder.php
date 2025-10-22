<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Patient, Doctor, Appointment, TimeSlot, WaitingRoom, Consultation, MedicalRecord, Prescription, MedicalCertificate};
use App\Enums\Gender;
use Illuminate\Support\Str;

/**
 * Scénarios d'urgence médicale
 *
 * Simule des cas d'urgence:
 * - Patient sans RDV qui se présente
 * - Consultation d'urgence prioritaire
 * - Dossier médical d'urgence
 * - Prescription urgente
 * - Certificat médical immédiat
 */
class EmergencyScenarioSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🚨 Creating emergency scenarios...');

        // Créer 3 scénarios d'urgence
        for ($i = 1; $i <= 3; $i++) {
            try {
                $this->createEmergencyScenario($i);
                $this->command->info("✓ Created emergency scenario {$i}/3");
            } catch (\Exception $e) {
                $this->command->error("Error creating emergency scenario {$i}: {$e->getMessage()}");
            }
        }

        $this->command->info('✅ Emergency scenarios created');
    }

    private function createEmergencyScenario(int $index): void
    {
        // Patient existant
        $patient = Patient::inRandomOrder()->first();
        $doctor = Doctor::inRandomOrder()->first();

        // Créer un créneau d'urgence (maintenant)
        $timeSlot = TimeSlot::create([
            'doctor_id' => $doctor->id,
            'date' => now()->toDateString(),
            'start_time' => now()->format('H:i:s'),
            'end_time' => now()->addMinutes(30)->format('H:i:s'),
            'is_available' => true,
        ]);

        // RDV d'urgence
        $appointment = Appointment::create([
            'user_id' => $patient->user_id,
            'patient_id' => $patient->id,
            'appointment_type_id' => \App\Models\AppointmentType::first()->id,
            'insurance_id' => $patient->primary_insurance_id,
            'time_slot_id' => $timeSlot->id,
            'appointment_date' => now()->toDateString(),
            'is_first_visit' => false,
            'reason' => 'URGENCE - ' . fake()->randomElement([
                'Douleur thoracique aiguë',
                'Forte fièvre persistante',
                'Difficultés respiratoires',
                'Traumatisme accidentel',
            ]),
            'status' => 'completed',
            'reference' => 'URG-' . strtoupper(Str::random(8)),
        ]);

        $timeSlot->update(['is_available' => false]);

        // Salle d'attente - priorité élevée
        WaitingRoom::create([
            'appointment_id' => $appointment->id,
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'status' => 'completed',
            'checked_in_at' => now()->subMinutes(10),
            'called_at' => now()->subMinutes(8),
            'consultation_started_at' => now()->subMinutes(7),
            'consultation_ended_at' => now()->subMinutes(2),
            'wait_time_minutes' => 2, // Temps d'attente minimal
            'consultation_duration_minutes' => 5,
            'queue_position' => 1,
            'checkin_method' => 'reception',
            'is_urgent' => true,
            'priority' => 'high',
        ]);

        // Consultation d'urgence
        $consultation = Consultation::create([
            'appointment_id' => $appointment->id,
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
            'chief_complaint' => $appointment->reason,
            'symptoms' => 'Patient en état d\'urgence nécessitant une prise en charge immédiate',
            'diagnosis' => fake()->randomElement([
                'Crise d\'angoisse sévère',
                'Infection respiratoire aiguë',
                'Traumatisme mineur nécessitant sutures',
                'Réaction allergique modérée',
            ]),
            'treatment_plan' => 'Traitement symptomatique immédiat. Surveillance. Orientation possible vers urgences hospitalières si aggravation.',
            'notes' => 'URGENCE - Prise en charge rapide effectuée',
            'prescriptions_notes' => 'Prescription d\'urgence délivrée',
            'vital_signs' => [
                'temperature' => round(37 + (rand(0, 30) / 10), 1),
                'blood_pressure' => rand(130, 160) . '/' . rand(80, 100),
                'heart_rate' => rand(80, 120),
                'respiratory_rate' => rand(18, 28),
                'oxygen_saturation' => rand(90, 98),
            ],
            'started_at' => now()->subMinutes(7),
            'completed_at' => now()->subMinutes(2),
            'duration_minutes' => 5,
            'status' => 'completed',
        ]);

        // Dossier médical d'urgence
        MedicalRecord::create([
            'patient_id' => $patient->id,
            'appointment_id' => $appointment->id,
            'doctor_id' => $doctor->id,
            'consultation_type' => 'emergency',
            'chief_complaint' => $consultation->chief_complaint,
            'diagnosis' => $consultation->diagnosis,
            'treatment_plan' => $consultation->treatment_plan,
            'patient_consent_given' => true,
            'patient_consent_date' => now(),
            'created_by' => $doctor->user_id,
        ]);

        // Prescription d'urgence
        Prescription::create([
            'prescription_number' => 'URG-RX-' . strtoupper(Str::random(10)),
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'appointment_id' => $appointment->id,
            'prescription_date' => now()->toDateString(),
            'valid_until' => now()->addDays(7)->toDateString(),
            'is_renewable' => false,
            'prescription_type' => 'urgent',
            'medications' => [
                [
                    'name' => fake()->randomElement(['Paracétamol', 'Ibuprofène', 'Amoxicilline']),
                    'dosage' => '500mg',
                    'frequency' => '3 fois par jour',
                    'duration' => '5 jours',
                    'instructions' => 'À prendre avec de l\'eau',
                ],
            ],
            'general_instructions' => 'PRESCRIPTION D\'URGENCE - À débuter immédiatement',
            'status' => 'active',
            'signed_at' => now(),
            'created_by' => $doctor->user_id,
        ]);

        // Certificat médical si nécessaire
        if (rand(0, 1)) {
            MedicalCertificate::create([
                'certificate_number' => 'URG-CERT-' . strtoupper(Str::random(10)),
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'appointment_id' => $appointment->id,
                'certificate_type' => 'sick_leave',
                'issue_date' => now()->toDateString(),
                'valid_from' => now()->toDateString(),
                'valid_until' => now()->addDays(2)->toDateString(),
                'duration_days' => 2,
                'diagnosis_summary' => 'Urgence médicale nécessitant repos',
                'status' => 'active',
                'patient_consent' => true,
                'consent_given_at' => now(),
                'signed_at' => now(),
                'verification_code' => strtoupper(Str::random(12)),
                'created_by' => $doctor->user_id,
            ]);
        }
    }
}
