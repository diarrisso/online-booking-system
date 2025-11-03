<?php

namespace App\Imports;

use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PatientsImport extends BaseImport
{
    protected function processRow(array $row): void
    {
        // Check if patient already exists by email
        $existingUser = User::where('email', $row['email'])->first();

        if ($existingUser && $existingUser->patient) {
            throw new \Exception('Patient already exists');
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

        // Assign patient role
        $patientRole = Role::where('name', 'patient')->first();
        if ($patientRole) {
            $user->roles()->syncWithoutDetaching([$patientRole->id]);
        }

        // Create or update patient record
        Patient::updateOrCreate(
            ['user_id' => $user->id],
            [
                'first_name' => $row['prenom'],
                'last_name' => $row['nom'],
                'phone' => $row['telephone'] ?? '',
                'date_of_birth' => $row['date_de_naissance'] ?? null,
                'gender' => $this->parseGender($row['genre'] ?? ''),
                'address' => $row['adresse'] ?? null,
                'city' => $row['ville'] ?? null,
                'postal_code' => $row['code_postal'] ?? null,
                'country' => $row['pays'] ?? 'France',
                'blood_type' => $row['groupe_sanguin'] ?? null,
                'allergies' => $row['allergies'] ?? null,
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
            'date_de_naissance' => 'nullable|date',
            'genre' => 'nullable|in:Masculin,Féminin,Autre,male,female,other',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'prenom.required' => 'Le prénom est obligatoire',
            'nom.required' => 'Le nom est obligatoire',
            'email.required' => 'L\'email est obligatoire',
            'email.email' => 'L\'email doit être valide',
        ];
    }
}
