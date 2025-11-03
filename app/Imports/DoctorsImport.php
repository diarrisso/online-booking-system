<?php

namespace App\Imports;

use App\Models\Doctor;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DoctorsImport extends BaseImport
{
    protected function processRow(array $row): void
    {
        // Check if doctor already exists by email
        $existingUser = User::where('email', $row['email'])->first();

        if ($existingUser && $existingUser->doctor) {
            throw new \Exception('Doctor already exists');
        }

        // Create user account
        $user = User::firstOrCreate(
            ['email' => $row['email']],
            [
                'name' => $row['prenom'].' '.$row['nom'],
                'password' => Hash::make('Welcome@123'), // Default password
                'locale' => 'fr',
                'timezone' => 'Europe/Paris',
            ]
        );

        // Assign doctor role
        $doctorRole = Role::where('name', 'doctor')->first();
        if ($doctorRole) {
            $user->roles()->syncWithoutDetaching([$doctorRole->id]);
        }

        // Create or update doctor record
        Doctor::updateOrCreate(
            ['user_id' => $user->id],
            [
                'first_name' => $row['prenom'],
                'last_name' => $row['nom'],
                'full_name' => $row['prenom'].' '.$row['nom'],
                'email' => $row['email'],
                'phone' => $row['telephone'] ?? '',
                'specialty' => $row['specialite'] ?? 'Médecine générale',
                'license_number' => $row['numero_licence'] ?? null,
                'consultation_fee' => $row['tarif_consultation'] ?? 50.00,
                'address' => $row['adresse'] ?? null,
                'city' => $row['ville'] ?? null,
                'postal_code' => $row['code_postal'] ?? null,
                'country' => $row['pays'] ?? 'France',
                'bio' => $row['bio'] ?? null,
            ]
        );
    }

    public function rules(): array
    {
        return [
            'prenom' => 'required|string|min:2',
            'nom' => 'required|string|min:2',
            'email' => 'required|email',
            'telephone' => 'nullable|string',
            'specialite' => 'nullable|string',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'prenom.required' => 'Le prénom est obligatoire',
            'nom.required' => 'Le nom est obligatoire',
            'email.required' => "L'email est obligatoire",
            'email.email' => "L'email doit être valide",
        ];
    }
}
