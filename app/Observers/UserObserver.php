<?php

namespace App\Observers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class UserObserver
{
    /**
     * Handle the User "created" event.
     * Automatically assign 'patient' role to new users if they don't have any role.
     * Does NOT assign patient role if user is created programmatically with a specific role.
     */
    public function created(User $user): void
    {
        // Check if user already has roles assigned
        // This allows seeders and admin creation to assign specific roles
        if ($user->roles()->count() === 0) {
            // Get the patient role
            $patientRole = Role::where('name', Role::PATIENT)->first();

            if ($patientRole) {
                // Assign patient role to the new user (use syncWithoutDetaching to avoid duplicates)
                $user->roles()->syncWithoutDetaching([$patientRole->id]);

                Log::info('Default patient role assigned to new user', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                ]);
            } else {
                Log::warning('Patient role not found in database. Cannot assign default role to user.', [
                    'user_id' => $user->id,
                ]);
            }
        }
    }
}
