<?php

namespace Database\Seeders;

use App\Enums\InsuranceType;
use App\Models\Insurance; // Assurez-vous que ce modèle existe
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class InsuranceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('de_DE');


        $insuranceBaseNames = [
            'Techniker Krankenkasse',
            'AOK',
            'Barmer',
            'DAK-Gesundheit',
            'IKK classic',
            'BKK',
            'Allianz Private Krankenversicherung',
            'Debeka Krankenversicherung',
            'DKV Deutsche Krankenversicherung',
            'Signal Iduna',
            'HUK-COBURG',
            'AXA Krankenversicherung',
            'Gothaer Krankenversicherung',
            'Generali Deutschland'
        ];

        $types = InsuranceType::values();

        for ($i = 0; $i < 10; $i++) {
            $baseName = $faker->randomElement($insuranceBaseNames);

            if ($faker->boolean(30)) {
                $baseName .= ' ' . $faker->randomElement(['Plus', 'Premium', 'Basis', 'Comfort']);
            }

            if ($faker->boolean(20)) {
                $baseName .= ' ' . $faker->state;
            }

            Insurance::create([
                'name' => $baseName,
                'types' => $faker->randomElement($types),
            ]);
        }
    }
}
