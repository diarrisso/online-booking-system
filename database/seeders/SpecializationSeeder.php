<?php

namespace Database\Seeders;

use App\Models\Specialization;
use Illuminate\Database\Seeder;

class SpecializationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $specializations = [
            [
                'name' => 'Médecine Générale',
                'description' => 'Consultation générale, suivi médical, prévention',
                'is_active' => true,
            ],
            [
                'name' => 'Pédiatrie',
                'description' => 'Soins médicaux pour enfants et adolescents',
                'is_active' => true,
            ],
            [
                'name' => 'Cardiologie',
                'description' => 'Diagnostic et traitement des maladies cardiovasculaires',
                'is_active' => true,
            ],
            [
                'name' => 'Dermatologie',
                'description' => 'Soins de la peau, des cheveux et des ongles',
                'is_active' => true,
            ],
            [
                'name' => 'Gynécologie',
                'description' => 'Santé reproductive féminine',
                'is_active' => true,
            ],
            [
                'name' => 'Ophtalmologie',
                'description' => 'Soins des yeux et de la vision',
                'is_active' => true,
            ],
            [
                'name' => 'ORL',
                'description' => 'Oreilles, nez, gorge et cou',
                'is_active' => true,
            ],
            [
                'name' => 'Psychiatrie',
                'description' => 'Santé mentale et troubles psychologiques',
                'is_active' => true,
            ],
            [
                'name' => 'Orthopédie',
                'description' => 'Système musculo-squelettique',
                'is_active' => true,
            ],
            [
                'name' => 'Neurologie',
                'description' => 'Système nerveux et troubles neurologiques',
                'is_active' => true,
            ],
        ];

        foreach ($specializations as $specialization) {
            Specialization::firstOrCreate(
                ['name' => $specialization['name']],
                $specialization
            );
        }

        $this->command->info('✅ Spécialités médicales créées avec succès !');
    }
}
