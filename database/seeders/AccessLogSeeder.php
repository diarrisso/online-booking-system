<?php

namespace Database\Seeders;

use App\Models\AccessLog;
use App\Models\User;
use App\Models\Patient;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AccessLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $patients = Patient::all();

        if ($users->isEmpty() || $patients->isEmpty()) {
            $this->command->warn('No users or patients found. Skipping AccessLog seeding.');
            return;
        }

        // Create access logs for random user-patient combinations
        foreach (range(1, 50) as $index) {
            AccessLog::factory()->create([
                'user_id' => $users->random()->id,
                'patient_id' => $patients->random()->id,
            ]);
        }

        $this->command->info('Access logs seeded successfully.');
    }
}
