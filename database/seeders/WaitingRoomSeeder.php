<?php

namespace Database\Seeders;

use App\Models\WaitingRoom;
use App\Models\Appointment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WaitingRoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $appointments = Appointment::where('status', 'confirmed')
            ->whereDate('appointment_date', now())
            ->get();

        if ($appointments->isEmpty()) {
            $this->command->warn('No confirmed appointments for today found. Skipping WaitingRoom seeding.');
            return;
        }

        // Create waiting room entries for today's appointments
        foreach ($appointments->random(min(5, $appointments->count())) as $appointment) {
            WaitingRoom::factory()->create([
                'appointment_id' => $appointment->id,
                'patient_id' => $appointment->patient_id,
            ]);
        }

        $this->command->info('Waiting room entries seeded successfully.');
    }
}
