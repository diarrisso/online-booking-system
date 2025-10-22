<?php

namespace App\Console\Commands;

use App\Models\Doctor;
use Illuminate\Console\Command;

class MigrateDoctorNames extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'doctors:migrate-names';

    /**
     * The console command description.
     */
    protected $description = 'Migrate doctor names from full_name to first_name and last_name';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Starting doctor names migration...');

        $doctors = Doctor::with('user')->get();
        $updated = 0;

        foreach ($doctors as $doctor) {
            $needsUpdate = false;
            $updates = [];

            // Get raw values to avoid accessors
            $rawFirstName = $doctor->getRawOriginal('first_name');
            $rawLastName = $doctor->getRawOriginal('last_name');
            $rawFullName = $doctor->getRawOriginal('full_name');

            // If first_name and last_name are empty but full_name exists
            if (empty($rawFirstName) && empty($rawLastName)) {
                if (! empty($rawFullName)) {
                    // Split full_name
                    $parts = explode(' ', trim($rawFullName));
                    $updates['first_name'] = $parts[0] ?? null;
                    $updates['last_name'] = isset($parts[1]) ? implode(' ', array_slice($parts, 1)) : null;
                    $needsUpdate = true;
                } elseif ($doctor->user && $doctor->user->name) {
                    // Use user name
                    $parts = explode(' ', trim($doctor->user->name));
                    $updates['first_name'] = $parts[0] ?? null;
                    $updates['last_name'] = isset($parts[1]) ? implode(' ', array_slice($parts, 1)) : null;
                    $needsUpdate = true;
                }
            }

            // Update full_name if it's empty but first_name/last_name exist
            if (empty($rawFullName) && ($rawFirstName || $rawLastName)) {
                $updates['full_name'] = trim(($rawFirstName ?? '').' '.($rawLastName ?? ''));
                $needsUpdate = true;
            }

            if ($needsUpdate && ! empty($updates)) {
                $doctor->updateQuietly($updates);
                $updated++;
                $firstName = $updates['first_name'] ?? $rawFirstName ?? '';
                $lastName = $updates['last_name'] ?? $rawLastName ?? '';
                $this->line("Updated: Dr. {$firstName} {$lastName}");
            }
        }

        $this->info("Migration complete! Updated {$updated} doctor(s).");

        return Command::SUCCESS;
    }
}
