<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer un utilisateur administrateur
        $admin = User::firstOrCreate(
            ['email' => 'admin@cabinet.com'],
            [
                'name' => 'Administrateur',
                'password' => Hash::make('Admin@123'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        // Assigner le rôle admin
        $adminRole = Role::where('name', Role::ADMIN)->first();
        if ($adminRole) {
            $admin->assignRole($adminRole);
        }

        $this->command->info('✅ Administrateur créé avec succès !');
        $this->command->info('📧 Email: admin@cabinet.com');
        $this->command->info('🔑 Mot de passe: Admin@123');

        // Créer un médecin
        $doctor = User::firstOrCreate(
            ['email' => 'docteur@cabinet.com'],
            [
                'name' => 'Dr. Martin',
                'password' => Hash::make('Docteur@123'),
                'is_admin' => false,
                'role' => 'doctor',
                'email_verified_at' => now(),
            ]
        );

        $doctorRole = Role::where('name', Role::DOCTOR)->first();
        if ($doctorRole) {
            $doctor->assignRole($doctorRole);
        }

        $this->command->info('✅ Médecin créé avec succès !');
        $this->command->info('📧 Email: docteur@cabinet.com');
        $this->command->info('🔑 Mot de passe: Docteur@123');

        // Créer une secrétaire
        $secretary = User::firstOrCreate(
            ['email' => 'secretaire@cabinet.com'],
            [
                'name' => 'Marie Dupont',
                'password' => Hash::make('Secretaire@123'),
                'is_admin' => false,
                'role' => 'secretary',
                'email_verified_at' => now(),
            ]
        );

        $secretaryRole = Role::where('name', Role::SECRETARY)->first();
        if ($secretaryRole) {
            $secretary->assignRole($secretaryRole);
        }

        $this->command->info('✅ Secrétaire créée avec succès !');
        $this->command->info('📧 Email: secretaire@cabinet.com');
        $this->command->info('🔑 Mot de passe: Secretaire@123');
    }
}
