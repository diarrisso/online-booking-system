<?php

namespace Database\Seeders;

use App\Enums\Gender;
use App\Models\{
    User,
    Patient,
    Doctor,
    Appointment,
    AppointmentType,
    TimeSlot,
    Insurance,
    Consultation,
    Prescription,
    MedicalRecord,
    Invoice,
    Payment,
    MedicalCertificate,
    PatientDocument,
    WaitingRoom
};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Crée un parcours patient complet de bout en bout
 *
 * Scénario:
 * 1. Patient s'inscrit sur la plateforme
 * 2. Patient prend un RDV
 * 3. Patient se présente en salle d'attente
 * 4. Consultation avec le docteur
 * 5. Création du dossier médical
 * 6. Prescription délivrée
 * 7. Certificat médical émis
 * 8. Facture générée
 * 9. Paiement effectué
 * 10. Documents patient ajoutés
 */
class CompletePatientJourneySeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🎬 Creating complete patient journey scenarios...');

        // Créer 5 parcours complets
        for ($i = 1; $i <= 5; $i++) {
            try {
                DB::transaction(function () use ($i) {
                    $this->createCompleteJourney($i);
                });
                $this->command->info("✓ Created complete journey {$i}/5");
            } catch (\Exception $e) {
                $this->command->error("Error creating journey {$i}: {$e->getMessage()}");
            }
        }

        $this->command->info('✅ Complete patient journey scenarios created');
    }

    private function createCompleteJourney(int $index): void
    {
        // 1. Création du patient
        $user = User::create([
            'name' => fake('fr_FR')->name(),
            'email' => "patient.journey.{$index}@cabinet-medical.fr",
            'password' => bcrypt('Patient@123'),
            'phone' => fake('fr_FR')->phoneNumber(),
            'address' => fake('fr_FR')->streetAddress(),
            'city' => fake('fr_FR')->city(),
            'postal_code' => fake('fr_FR')->postcode(),
            'timezone' => 'Europe/Paris',
            'locale' => 'fr',
            'role' => 'patient',
        ]);

        $insurance = Insurance::first();

        $patient = Patient::create([
            'user_id' => $user->id,
            'first_name' => $user->name,
            'last_name' => fake('fr_FR')->lastName(),
            'email' => $user->email,
            'phone' => $user->phone,
            'gender' => fake()->randomElement(Gender::values()),
            'date_of_birth' => fake()->dateTimeBetween('-60 years', '-20 years'),
            'address' => $user->address,
            'city' => $user->city,
            'postal_code' => $user->postal_code,
            'primary_insurance_id' => $insurance->id,
            'blood_type' => fake()->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
            'allergies' => fake()->optional()->sentence(),
        ]);

        // 2. Création du rendez-vous
        $doctor = Doctor::with('user')->inRandomOrder()->first();
        $appointmentType = AppointmentType::inRandomOrder()->first();

        $timeSlot = TimeSlot::where('is_available', true)
            ->where('doctor_id', $doctor->id)
            ->where('date', '>=', now())
            ->first();

        if (!$timeSlot) {
            // Créer un créneau si aucun disponible
            $timeSlot = TimeSlot::create([
                'doctor_id' => $doctor->id,
                'date' => now()->addDays(rand(1, 7)),
                'start_time' => '09:00:00',
                'end_time' => '09:30:00',
                'is_available' => true,
            ]);
        }

        $appointment = Appointment::create([
            'user_id' => $user->id,
            'patient_id' => $patient->id,
            'appointment_type_id' => $appointmentType->id,
            'insurance_id' => $insurance->id,
            'time_slot_id' => $timeSlot->id,
            'appointment_date' => $timeSlot->date,
            'is_first_visit' => true,
            'reason' => 'Consultation générale - Premier rendez-vous',
            'status' => 'completed',
            'reference' => 'APT-' . strtoupper(Str::random(8)),
        ]);

        $timeSlot->update(['is_available' => false]);

        // 3. Salle d'attente
        $waitingRoom = WaitingRoom::create([
            'appointment_id' => $appointment->id,
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'status' => 'completed',
            'checked_in_at' => now()->subMinutes(60),
            'called_at' => now()->subMinutes(45),
            'consultation_started_at' => now()->subMinutes(40),
            'consultation_ended_at' => now()->subMinutes(10),
            'wait_time_minutes' => 15,
            'consultation_duration_minutes' => 30,
            'queue_position' => 1,
            'checkin_method' => 'reception',
            'priority' => 'normal',
        ]);

        // 4. Consultation
        $consultation = Consultation::create([
            'appointment_id' => $appointment->id,
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
            'chief_complaint' => 'Fatigue persistante et maux de tête',
            'symptoms' => 'Le patient se plaint de fatigue chronique depuis 2 semaines, accompagnée de maux de tête récurrents.',
            'diagnosis' => 'Syndrome de fatigue chronique avec céphalées de tension',
            'treatment_plan' => 'Repos, hydratation, paracétamol si nécessaire. Suivi dans 2 semaines.',
            'notes' => 'Patient en bon état général. Pas de signes alarmants.',
            'prescriptions_notes' => 'Prescription de paracétamol 1g 3x/jour si besoin',
            'follow_up_notes' => 'Revoir dans 2 semaines si les symptômes persistent',
            'next_appointment_date' => now()->addWeeks(2),
            'vital_signs' => [
                'temperature' => 36.8,
                'blood_pressure' => '120/80',
                'heart_rate' => 72,
                'respiratory_rate' => 16,
                'oxygen_saturation' => 98,
            ],
            'started_at' => now()->subMinutes(40),
            'completed_at' => now()->subMinutes(10),
            'duration_minutes' => 30,
            'status' => 'completed',
        ]);

        // 5. Dossier médical
        $medicalRecord = MedicalRecord::create([
            'patient_id' => $patient->id,
            'appointment_id' => $appointment->id,
            'doctor_id' => $doctor->id,
            'consultation_type' => 'initial',
            'chief_complaint' => $consultation->chief_complaint,
            'history_of_present_illness' => $consultation->symptoms,
            'physical_examination' => 'Examen physique normal. Pas de signes pathologiques.',
            'temperature' => '36.8',
            'blood_pressure' => '120/80',
            'heart_rate' => 72,
            'respiratory_rate' => 16,
            'weight' => 70.5,
            'height' => 175.0,
            'bmi' => 23.0,
            'oxygen_saturation' => 98,
            'diagnosis' => $consultation->diagnosis,
            'treatment_plan' => $consultation->treatment_plan,
            'medications_prescribed' => 'Paracétamol 1g',
            'follow_up_instructions' => $consultation->follow_up_notes,
            'next_appointment_date' => $consultation->next_appointment_date,
            'patient_consent_given' => true,
            'patient_consent_date' => now(),
            'created_by' => $doctor->user_id,
        ]);

        // 6. Prescription
        $prescription = Prescription::create([
            'prescription_number' => 'RX-' . strtoupper(Str::random(10)),
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'medical_record_id' => $medicalRecord->id,
            'appointment_id' => $appointment->id,
            'prescription_date' => now()->toDateString(),
            'valid_until' => now()->addMonths(3)->toDateString(),
            'is_renewable' => true,
            'renewal_count' => 0,
            'prescription_type' => 'standard',
            'medications' => [
                [
                    'name' => 'Paracétamol',
                    'dosage' => '1000mg',
                    'frequency' => '3 fois par jour',
                    'duration' => '7 jours',
                    'instructions' => 'À prendre si besoin avec un grand verre d\'eau',
                ],
            ],
            'general_instructions' => 'Ne pas dépasser 3g par jour. Espacer les prises de 6 heures minimum.',
            'warnings' => 'En cas de persistance des symptômes, consulter votre médecin.',
            'status' => 'active',
            'signed_at' => now(),
            'created_by' => $doctor->user_id,
        ]);

        // 7. Certificat médical (optionnel)
        if (rand(0, 1)) {
            $certificate = MedicalCertificate::create([
                'certificate_number' => 'CERT-' . strtoupper(Str::random(10)),
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'medical_record_id' => $medicalRecord->id,
                'appointment_id' => $appointment->id,
                'certificate_type' => 'sick_leave',
                'issue_date' => now()->toDateString(),
                'valid_from' => now()->toDateString(),
                'valid_until' => now()->addDays(3)->toDateString(),
                'duration_days' => 3,
                'diagnosis_summary' => 'Syndrome de fatigue nécessitant un repos',
                'medical_findings' => 'Patient fatigué nécessitant un arrêt temporaire',
                'recommendations' => 'Repos complet pendant 3 jours',
                'status' => 'active',
                'patient_consent' => true,
                'consent_given_at' => now(),
                'signed_at' => now(),
                'verification_code' => strtoupper(Str::random(12)),
                'created_by' => $doctor->user_id,
            ]);
        }

        // 8. Facture
        $invoice = Invoice::create([
            'invoice_number' => 'INV-' . date('Ymd') . '-' . str_pad($index, 4, '0', STR_PAD_LEFT),
            'patient_id' => $patient->id,
            'appointment_id' => $appointment->id,
            'doctor_id' => $doctor->id,
            'subtotal' => $appointmentType->duration * 1.5, // 1.5€ par minute
            'tax_rate' => 20.00,
            'tax_amount' => ($appointmentType->duration * 1.5) * 0.20,
            'discount' => 0.00,
            'total' => ($appointmentType->duration * 1.5) * 1.20,
            'payment_status' => 'paid',
            'paid_amount' => ($appointmentType->duration * 1.5) * 1.20,
            'balance' => 0.00,
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(30)->toDateString(),
            'paid_date' => now()->toDateString(),
            'insurance_id' => $insurance->id,
            'insurance_coverage' => ($appointmentType->duration * 1.5) * 0.70,
            'patient_responsibility' => ($appointmentType->duration * 1.5) * 0.30,
            'sent_to_insurance' => true,
            'insurance_sent_at' => now(),
            'created_by' => $doctor->user_id,
        ]);

        // 9. Paiement
        $payment = Payment::create([
            'invoice_id' => $invoice->id,
            'payment_reference' => 'PAY-' . strtoupper(Str::random(12)),
            'amount' => $invoice->patient_responsibility,
            'payment_method' => fake()->randomElement(['card', 'cash', 'bank_transfer']),
            'status' => 'completed',
            'payment_date' => now(),
            'processed_at' => now(),
            'transaction_id' => 'TRX-' . strtoupper(Str::random(16)),
            'processed_by' => $doctor->user_id,
        ]);

        // 10. Documents patient (optionnel)
        if (rand(0, 1)) {
            PatientDocument::create([
                'patient_id' => $patient->id,
                'uploaded_by' => $doctor->user_id,
                'title' => 'Résultats d\'analyse sanguine',
                'description' => 'Analyses de routine effectuées',
                'file_name' => 'blood_test_results.pdf',
                'file_path' => 'documents/patients/' . $patient->id . '/blood_test_results.pdf',
                'file_type' => 'laboratory_result',
                'mime_type' => 'application/pdf',
                'file_size' => rand(100000, 500000),
                'document_date' => now()->toDateString(),
                'is_shared_with_patient' => true,
            ]);
        }
    }
}
