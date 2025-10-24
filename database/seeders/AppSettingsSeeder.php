<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use Illuminate\Database\Seeder;

class AppSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AppSetting::query()->firstOrCreate(
            ['id' => 1],
            [
                'primary_color' => '204 70% 57%',
                'secondary_color' => '0 0% 92.1%',
                'default_locale' => 'fr',
                'fallback_locale' => 'en',
                'app_name' => 'Cabinet Médical',
                'timezone' => 'Europe/Paris',
                'default_theme' => 'system',
            ]
        );

        $this->command->info('✅ Application settings seeded successfully!');
    }
}
