<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\AppointmentType;
use App\Models\Doctor;
use App\Models\Insurance;
use App\Models\Invoice;
use App\Models\MedicalCertificate;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Prescription;
use App\Models\Role;
use App\Models\Staff;
use App\Models\StaffLeave;
use App\Models\StaffLeaveBalance;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creating test data...');

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Administrator']);
        $doctorRole = Role::firstOrCreate(['name' => 'doctor'], ['display_name' => 'Doctor']);
        $patientRole = Role::firstOrCreate(['name' => 'patient'], ['display_name' => 'Patient']);
        $secretaryRole = Role::firstOrCreate(['name' => 'secretary'], ['display_name' => 'Secretary']);

        // Create Admin
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@cabinet.com'],
            [
                'name' => 'Laura Neumann',
                'password' => Hash::make('Admin@123'),
                'email_verified_at' => now(),
            ]
        );
        $adminUser->roles()->syncWithoutDetaching([$adminRole->id]);
        $this->command->info('  ✓ Admin created');

        // Create Secretary
        $secretaryUser = User::firstOrCreate(
            ['email' => 'secretaire@cabinet.com'],
            [
                'name' => 'Marie Dupont',
                'password' => Hash::make('Secretaire@123'),
                'email_verified_at' => now(),
            ]
        );
        $secretaryUser->roles()->syncWithoutDetaching([$secretaryRole->id]);
        $this->command->info('  ✓ Secretary created');

        // Create Doctor
        $doctorUser = User::firstOrCreate(
            ['email' => 'docteur@cabinet.com'],
            [
                'name' => 'Dr. Jean Martin',
                'password' => Hash::make('Docteur@123'),
                'email_verified_at' => now(),
            ]
        );
        $doctorUser->roles()->syncWithoutDetaching([$doctorRole->id]);

        $doctor = Doctor::firstOrCreate(
            ['user_id' => $doctorUser->id],
            [
                'first_name' => 'Jean',
                'last_name' => 'Martin',
                'email' => 'docteur@cabinet.com',
                'phone' => '+33 6 12 34 56 78',
                'specialization' => 'Médecine Générale',
                'license_number' => 'MED-2024-001',
                'consultation_fee' => 50.00,
                'biography' => 'Médecin généraliste avec 15 ans d\'expérience.',
                'is_active' => true,
            ]
        );
        $this->command->info('  ✓ Doctor created');

        // Create Patient
        $patientUser = User::firstOrCreate(
            ['email' => 'patient@cabinet.com'],
            [
                'name' => 'Sophie Bernard',
                'password' => Hash::make('Patient@123'),
                'email_verified_at' => now(),
            ]
        );
        $patientUser->roles()->syncWithoutDetaching([$patientRole->id]);

        $patient = Patient::firstOrCreate(
            ['user_id' => $patientUser->id],
            [
                'first_name' => 'Sophie',
                'last_name' => 'Bernard',
                'email' => 'patient@cabinet.com',
                'phone' => '+33 6 98 76 54 32',
                'date_of_birth' => '1985-03-15',
                'gender' => 'female',
                'address' => '123 Rue de la Paix',
                'city' => 'Paris',
                'postal_code' => '75001',
                'blood_type' => 'A+',
            ]
        );
        $this->command->info('  ✓ Patient created');

        // Create Insurance
        $insurance = Insurance::firstOrCreate(
            ['name' => 'CPAM'],
            [
                'types' => 'gesetzlich',
            ]
        );

        // Create Appointment Types
        $consultationType = AppointmentType::firstOrCreate(
            ['name' => 'Consultation'],
            [
                'duration' => 30,
                'color' => '#3B82F6',
                'is_active' => true,
            ]
        );

        $followUpType = AppointmentType::firstOrCreate(
            ['name' => 'Suivi'],
            [
                'duration' => 15,
                'color' => '#10B981',
                'is_active' => true,
            ]
        );

        // Create Time Slots
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
        foreach ($days as $day) {
            TimeSlot::firstOrCreate(
                [
                    'doctor_id' => $doctor->id,
                    'day_of_week' => $day,
                    'start_time' => '09:00',
                ],
                [
                    'end_time' => '12:00',
                    'slot_duration' => 30,
                    'max_patients' => 6,
                    'is_active' => true,
                ]
            );
            TimeSlot::firstOrCreate(
                [
                    'doctor_id' => $doctor->id,
                    'day_of_week' => $day,
                    'start_time' => '14:00',
                ],
                [
                    'end_time' => '18:00',
                    'slot_duration' => 30,
                    'max_patients' => 8,
                    'is_active' => true,
                ]
            );
        }
        $this->command->info('  ✓ Time slots created');

        // Create Appointments
        $appointments = [];
        $statuses = ['pending', 'confirmed', 'completed', 'cancelled'];

        for ($i = 0; $i < 5; $i++) {
            $date = now()->addDays($i - 2);
            $status = $statuses[$i % 4];

            $appointment = Appointment::firstOrCreate(
                [
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctor->id,
                    'appointment_date' => $date->format('Y-m-d'),
                    'appointment_time' => '09:' . str_pad($i * 30 % 60, 2, '0', STR_PAD_LEFT),
                ],
                [
                    'appointment_type_id' => $i % 2 == 0 ? $consultationType->id : $followUpType->id,
                    'status' => $status,
                    'note' => 'Rendez-vous de test #' . ($i + 1),
                    'is_first_visit' => $i == 0,
                ]
            );
            $appointments[] = $appointment;
        }
        $this->command->info('  ✓ 5 Appointments created');

        // Create Medical Records
        for ($i = 0; $i < 3; $i++) {
            MedicalRecord::firstOrCreate(
                [
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctor->id,
                    'visit_date' => now()->subDays($i * 7),
                ],
                [
                    'chief_complaint' => ['Fatigue', 'Maux de tête', 'Douleur abdominale'][$i],
                    'diagnosis' => ['Syndrome grippal', 'Céphalée de tension', 'Gastrite'][$i],
                    'treatment_plan' => 'Traitement prescrit avec suivi dans une semaine.',
                    'notes' => 'Patient en bonne santé générale.',
                ]
            );
        }
        $this->command->info('  ✓ 3 Medical records created');

        // Create Prescriptions
        for ($i = 0; $i < 3; $i++) {
            Prescription::firstOrCreate(
                [
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctor->id,
                    'prescription_date' => now()->subDays($i * 5),
                ],
                [
                    'medications' => json_encode([
                        [
                            'name' => ['Paracétamol', 'Ibuprofène', 'Amoxicilline'][$i],
                            'dosage' => ['500mg', '400mg', '1g'][$i],
                            'frequency' => '3 fois par jour',
                            'duration' => '5 jours',
                        ]
                    ]),
                    'instructions' => 'Prendre pendant les repas.',
                    'valid_until' => now()->addDays(30 - $i * 5),
                    'status' => ['active', 'dispensed', 'expired'][$i],
                ]
            );
        }
        $this->command->info('  ✓ 3 Prescriptions created');

        // Create Medical Certificates
        for ($i = 0; $i < 3; $i++) {
            MedicalCertificate::firstOrCreate(
                [
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctor->id,
                    'issue_date' => now()->subDays($i * 10),
                ],
                [
                    'certificate_type' => ['sick_leave', 'fitness', 'sport'][$i],
                    'valid_from' => now()->subDays($i * 10),
                    'valid_until' => now()->addDays(30 - $i * 10),
                    'diagnosis' => 'Diagnostic médical',
                    'recommendations' => 'Repos recommandé',
                    'status' => 'active',
                ]
            );
        }
        $this->command->info('  ✓ 3 Medical certificates created');

        // Create Invoices
        for ($i = 0; $i < 4; $i++) {
            $invoice = Invoice::firstOrCreate(
                [
                    'patient_id' => $patient->id,
                    'invoice_number' => 'INV-2024-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                ],
                [
                    'doctor_id' => $doctor->id,
                    'issue_date' => now()->subDays($i * 7),
                    'due_date' => now()->addDays(30 - $i * 7),
                    'subtotal' => 50.00,
                    'tax' => 0,
                    'discount' => 0,
                    'total' => 50.00,
                    'status' => ['paid', 'pending', 'overdue', 'paid'][$i],
                ]
            );

            // Add payment for paid invoices
            if ($invoice->status === 'paid') {
                Payment::firstOrCreate(
                    [
                        'invoice_id' => $invoice->id,
                    ],
                    [
                        'amount' => 50.00,
                        'payment_date' => now()->subDays($i * 7),
                        'payment_method' => ['card', 'cash', 'transfer', 'card'][$i],
                    ]
                );
            }
        }
        $this->command->info('  ✓ 4 Invoices created');

        // Create Staff Members
        $staffData = [
            ['first_name' => 'Claire', 'last_name' => 'Petit', 'position' => 'nurse', 'email' => 'claire.petit@cabinet.com'],
            ['first_name' => 'Pierre', 'last_name' => 'Moreau', 'position' => 'receptionist', 'email' => 'pierre.moreau@cabinet.com'],
            ['first_name' => 'Julie', 'last_name' => 'Leroy', 'position' => 'lab_technician', 'email' => 'julie.leroy@cabinet.com'],
        ];

        foreach ($staffData as $index => $data) {
            $staffUser = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['first_name'] . ' ' . $data['last_name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );

            $staff = Staff::firstOrCreate(
                ['email' => $data['email']],
                [
                    'user_id' => $staffUser->id,
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'position' => $data['position'],
                    'employment_type' => 'full_time',
                    'status' => 'active',
                    'employee_number' => 'EMP-' . str_pad($index + 1, 3, '0', STR_PAD_LEFT),
                    'hire_date' => now()->subMonths(rand(6, 24)),
                ]
            );

            // Create leave balances
            foreach (['vacation' => 25, 'sick_leave' => 15, 'compensatory' => 10] as $type => $days) {
                StaffLeaveBalance::firstOrCreate(
                    [
                        'staff_id' => $staff->id,
                        'year' => now()->year,
                        'leave_type' => $type,
                    ],
                    [
                        'total_days' => $days,
                        'used_days' => rand(0, 5),
                        'remaining_days' => $days - rand(0, 5),
                        'carried_over' => 0,
                    ]
                );
            }
        }
        $this->command->info('  ✓ 3 Staff members created');

        // Create Staff Leaves
        $staffMembers = Staff::all();
        $leaveStatuses = ['pending', 'approved', 'rejected'];
        $leaveTypes = ['vacation', 'sick_leave', 'compensatory'];

        foreach ($staffMembers as $index => $staff) {
            StaffLeave::firstOrCreate(
                [
                    'staff_id' => $staff->id,
                    'start_date' => now()->addDays($index * 3),
                ],
                [
                    'end_date' => now()->addDays($index * 3 + 2),
                    'leave_type' => $leaveTypes[$index % 3],
                    'reason' => 'Demande de congé pour raisons personnelles',
                    'status' => $leaveStatuses[$index % 3],
                    'total_days' => 3,
                ]
            );
        }
        $this->command->info('  ✓ Staff leaves created');

        $this->command->info('');
        $this->command->info('✅ Test data seeding completed!');
        $this->command->info('');
        $this->command->info('Test accounts:');
        $this->command->info('  Admin:     admin@cabinet.com / Admin@123');
        $this->command->info('  Doctor:    docteur@cabinet.com / Docteur@123');
        $this->command->info('  Patient:   patient@cabinet.com / Patient@123');
        $this->command->info('  Secretary: secretaire@cabinet.com / Secretaire@123');
    }
}
