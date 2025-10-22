<?php

namespace Database\Seeders;

use App\Models\Message;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get doctors and patients
        $doctors = User::whereHas('roles', function ($query) {
            $query->where('name', 'doctor');
        })->get();
        $patients = Patient::with('user')->get();

        if ($doctors->isEmpty() || $patients->isEmpty()) {
            $this->command->warn('No doctors or patients found. Skipping message seeding.');

            return;
        }

        // Create conversations between patients and doctors
        foreach ($patients->take(10) as $patient) {
            $doctor = $doctors->random();

            // Initial message from patient
            $initialMessage = Message::factory()->create([
                'sender_id' => $patient->user_id,
                'recipient_id' => $doctor->id,
                'subject' => 'Question concernant mon traitement',
                'message' => 'Bonjour Docteur, j\'ai une question concernant le traitement que vous m\'avez prescrit. Puis-je prendre les médicaments avec de la nourriture ?',
                'is_read' => true,
                'read_at' => now()->subHours(rand(1, 24)),
            ]);

            // Doctor's reply
            $doctorReply = Message::factory()->reply($initialMessage)->create([
                'message' => 'Bonjour, oui vous pouvez prendre vos médicaments pendant les repas. N\'hésitez pas si vous avez d\'autres questions.',
                'is_read' => true,
                'read_at' => now()->subHours(rand(1, 12)),
            ]);

            // Patient's thank you message
            Message::factory()->reply($doctorReply)->create([
                'message' => 'Merci beaucoup pour votre réponse rapide !',
                'is_read' => rand(0, 1) === 1,
                'read_at' => rand(0, 1) === 1 ? now()->subHours(rand(1, 6)) : null,
            ]);
        }

        // Create some unread messages
        foreach ($patients->take(5) as $patient) {
            $doctor = $doctors->random();

            Message::factory()->unread()->create([
                'sender_id' => $patient->user_id,
                'recipient_id' => $doctor->id,
                'subject' => 'Demande de rendez-vous urgent',
                'message' => 'Bonjour Docteur, je souhaiterais prendre un rendez-vous urgent. Mes symptômes se sont aggravés.',
            ]);
        }

        // Create some read messages without replies
        foreach ($patients->take(8) as $patient) {
            $doctor = $doctors->random();

            Message::factory()->read()->create([
                'sender_id' => $patient->user_id,
                'recipient_id' => $doctor->id,
                'subject' => 'Résultats d\'analyses',
                'message' => 'Bonjour, mes résultats d\'analyses sont-ils disponibles ? Merci.',
            ]);
        }

        // Create messages from doctors to patients
        foreach ($patients->take(6) as $patient) {
            $doctor = $doctors->random();

            Message::factory()->create([
                'sender_id' => $doctor->id,
                'recipient_id' => $patient->user_id,
                'subject' => 'Rappel - Prochain rendez-vous',
                'message' => 'Bonjour, je vous rappelle votre rendez-vous de suivi prévu la semaine prochaine. N\'oubliez pas d\'apporter vos dernières analyses.',
                'is_read' => rand(0, 1) === 1,
                'read_at' => rand(0, 1) === 1 ? now()->subHours(rand(1, 48)) : null,
            ]);
        }

        $this->command->info('Messages seeded successfully!');
    }
}
