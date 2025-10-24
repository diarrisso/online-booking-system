<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Permissions
        $permissions = [
            // Appointments
            ['name' => 'manage_appointments', 'display_name' => 'Gérer les rendez-vous', 'module' => 'appointments'],
            ['name' => 'view_appointments', 'display_name' => 'Voir les rendez-vous', 'module' => 'appointments'],
            ['name' => 'create_appointments', 'display_name' => 'Créer des rendez-vous', 'module' => 'appointments'],
            ['name' => 'edit_appointments', 'display_name' => 'Modifier les rendez-vous', 'module' => 'appointments'],
            ['name' => 'delete_appointments', 'display_name' => 'Supprimer les rendez-vous', 'module' => 'appointments'],

            // Patients
            ['name' => 'manage_patients', 'display_name' => 'Gérer les patients', 'module' => 'patients'],
            ['name' => 'view_patients', 'display_name' => 'Voir les patients', 'module' => 'patients'],
            ['name' => 'create_patients', 'display_name' => 'Créer des patients', 'module' => 'patients'],
            ['name' => 'edit_patients', 'display_name' => 'Modifier les patients', 'module' => 'patients'],
            ['name' => 'delete_patients', 'display_name' => 'Supprimer les patients', 'module' => 'patients'],

            // Documents
            ['name' => 'manage_documents', 'display_name' => 'Gérer les documents', 'module' => 'documents'],
            ['name' => 'view_documents', 'display_name' => 'Voir les documents', 'module' => 'documents'],
            ['name' => 'upload_documents', 'display_name' => 'Télécharger des documents', 'module' => 'documents'],
            ['name' => 'download_documents', 'display_name' => 'Télécharger des documents', 'module' => 'documents'],
            ['name' => 'delete_documents', 'display_name' => 'Supprimer des documents', 'module' => 'documents'],

            // Doctors
            ['name' => 'manage_doctors', 'display_name' => 'Gérer les médecins', 'module' => 'doctors'],
            ['name' => 'view_doctors', 'display_name' => 'Voir les médecins', 'module' => 'doctors'],

            // Settings
            ['name' => 'manage_settings', 'display_name' => 'Gérer les paramètres', 'module' => 'settings'],
            ['name' => 'view_settings', 'display_name' => 'Voir les paramètres', 'module' => 'settings'],

            // Statistics
            ['name' => 'view_statistics', 'display_name' => 'Voir les statistiques', 'module' => 'statistics'],
            ['name' => 'view_dashboard', 'display_name' => 'Voir le tableau de bord', 'module' => 'dashboard'],

            // Prescriptions
            ['name' => 'manage_prescriptions', 'display_name' => 'Gérer les ordonnances', 'module' => 'prescriptions'],
            ['name' => 'view_prescriptions', 'display_name' => 'Voir les ordonnances', 'module' => 'prescriptions'],
            ['name' => 'create_prescriptions', 'display_name' => 'Créer des ordonnances', 'module' => 'prescriptions'],
            ['name' => 'edit_prescriptions', 'display_name' => 'Modifier les ordonnances', 'module' => 'prescriptions'],
            ['name' => 'delete_prescriptions', 'display_name' => 'Supprimer les ordonnances', 'module' => 'prescriptions'],

            // Medical Records
            ['name' => 'manage_medical_records', 'display_name' => 'Gérer les dossiers médicaux', 'module' => 'medical_records'],
            ['name' => 'view_medical_records', 'display_name' => 'Voir les dossiers médicaux', 'module' => 'medical_records'],
            ['name' => 'create_medical_records', 'display_name' => 'Créer des dossiers médicaux', 'module' => 'medical_records'],
            ['name' => 'edit_medical_records', 'display_name' => 'Modifier les dossiers médicaux', 'module' => 'medical_records'],
            ['name' => 'delete_medical_records', 'display_name' => 'Supprimer les dossiers médicaux', 'module' => 'medical_records'],

            // Medical Certificates
            ['name' => 'manage_certificates', 'display_name' => 'Gérer les certificats médicaux', 'module' => 'certificates'],
            ['name' => 'view_certificates', 'display_name' => 'Voir les certificats médicaux', 'module' => 'certificates'],
            ['name' => 'create_certificates', 'display_name' => 'Créer des certificats médicaux', 'module' => 'certificates'],
            ['name' => 'edit_certificates', 'display_name' => 'Modifier les certificats médicaux', 'module' => 'certificates'],
            ['name' => 'delete_certificates', 'display_name' => 'Supprimer les certificats médicaux', 'module' => 'certificates'],

            // Invoices
            ['name' => 'manage_invoices', 'display_name' => 'Gérer les factures', 'module' => 'invoices'],
            ['name' => 'view_invoices', 'display_name' => 'Voir les factures', 'module' => 'invoices'],
            ['name' => 'create_invoices', 'display_name' => 'Créer des factures', 'module' => 'invoices'],
            ['name' => 'edit_invoices', 'display_name' => 'Modifier les factures', 'module' => 'invoices'],
            ['name' => 'delete_invoices', 'display_name' => 'Supprimer les factures', 'module' => 'invoices'],

            // Time Slots
            ['name' => 'manage_time_slots', 'display_name' => 'Gérer les créneaux horaires', 'module' => 'time_slots'],
            ['name' => 'view_time_slots', 'display_name' => 'Voir les créneaux horaires', 'module' => 'time_slots'],

            // Waiting Room
            ['name' => 'manage_waiting_room', 'display_name' => 'Gérer la salle d\'attente', 'module' => 'waiting_room'],
            ['name' => 'view_waiting_room', 'display_name' => 'Voir la salle d\'attente', 'module' => 'waiting_room'],
        ];

        foreach ($permissions as $permissionData) {
            Permission::firstOrCreate(
                ['name' => $permissionData['name']],
                $permissionData
            );
        }

        // Create Roles
        $adminRole = Role::firstOrCreate(
            ['name' => Role::ADMIN],
            [
                'display_name' => 'Administrateur',
                'description' => 'Accès complet à toutes les fonctionnalités du système',
            ]
        );

        $doctorRole = Role::firstOrCreate(
            ['name' => Role::DOCTOR],
            [
                'display_name' => 'Médecin',
                'description' => 'Accès aux rendez-vous, patients et documents médicaux',
            ]
        );

        $secretaryRole = Role::firstOrCreate(
            ['name' => Role::SECRETARY],
            [
                'display_name' => 'Secrétaire',
                'description' => 'Gestion des rendez-vous et des patients',
            ]
        );

        $patientRole = Role::firstOrCreate(
            ['name' => Role::PATIENT],
            [
                'display_name' => 'Patient',
                'description' => 'Accès personnel aux rendez-vous et documents',
            ]
        );

        // Assign Permissions to Admin (all permissions)
        $adminRole->permissions()->sync(Permission::all());

        // Assign Permissions to Doctor
        $doctorPermissions = Permission::whereIn('name', [
            'view_appointments',
            'create_appointments',
            'edit_appointments',
            'view_patients',
            'edit_patients',
            'manage_documents',
            'view_documents',
            'upload_documents',
            'download_documents',
            'view_dashboard',
            'view_statistics',
            'manage_prescriptions',
            'view_prescriptions',
            'create_prescriptions',
            'edit_prescriptions',
            'delete_prescriptions',
            'manage_medical_records',
            'view_medical_records',
            'create_medical_records',
            'edit_medical_records',
            'manage_certificates',
            'view_certificates',
            'create_certificates',
        ])->get();
        $doctorRole->permissions()->sync($doctorPermissions);

        // Assign Permissions to Secretary
        $secretaryPermissions = Permission::whereIn('name', [
            'manage_appointments',
            'view_appointments',
            'create_appointments',
            'edit_appointments',
            'delete_appointments',
            'view_patients',
            'create_patients',
            'edit_patients',
            'view_documents',
            'upload_documents',
            'download_documents',
            'view_dashboard',
        ])->get();
        $secretaryRole->permissions()->sync($secretaryPermissions);

        // Assign Permissions to Patient (minimal permissions)
        $patientPermissions = Permission::whereIn('name', [
            'view_documents',
            'download_documents',
        ])->get();
        $patientRole->permissions()->sync($patientPermissions);

        $this->command->info('Roles and permissions seeded successfully!');
    }
}
