<?php

namespace Database\Seeders;

use App\Models\ClinicOpeningHour;
use App\Models\ClinicSetting;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use Illuminate\Database\Seeder;

class ClinicSchedulingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🏥 Seeding Clinic Scheduling System...');

        // 1. Create clinic settings
        $this->command->info('📋 Creating clinic settings...');
        ClinicSetting::query()->firstOrCreate(
            ['id' => 1],
            [
                'clinic_name' => 'Cabinet Médical',
                'country_code' => 'FR',
                'timezone' => 'Europe/Paris',
                'default_slot_duration' => 30,
                'buffer_time' => 5,
                'advance_booking_days' => 90,
                'min_booking_notice' => 60,
                'auto_generate_slots' => true,
                'allow_weekend_bookings' => false,
                'sync_public_holidays' => true,
            ]
        );

        // 2. Create clinic opening hours (Monday to Friday: 9:00 - 18:00)
        $this->command->info('🕐 Creating clinic opening hours...');

        $weekdays = [
            1 => ['Monday', '09:00', '18:00', false],
            2 => ['Tuesday', '09:00', '18:00', false],
            3 => ['Wednesday', '09:00', '18:00', false],
            4 => ['Thursday', '09:00', '18:00', false],
            5 => ['Friday', '09:00', '18:00', false],
            6 => ['Saturday', '09:00', '13:00', true], // Closed
            0 => ['Sunday', '09:00', '18:00', true], // Closed
        ];

        foreach ($weekdays as $dayOfWeek => [$name, $open, $close, $isClosed]) {
            ClinicOpeningHour::query()->updateOrCreate(
                ['day_of_week' => $dayOfWeek],
                [
                    'open_time' => $open,
                    'close_time' => $close,
                    'is_closed' => $isClosed,
                ]
            );
        }

        // 3. Create default schedules for all existing doctors
        $this->command->info('👨‍⚕️ Creating doctor schedules...');

        $doctors = Doctor::query()->with('user')->get();

        foreach ($doctors as $doctor) {
            DoctorSchedule::query()->firstOrCreate(
                ['doctor_id' => $doctor->id],
                [
                    'use_clinic_hours' => true,
                    'slot_duration' => null,
                    'buffer_time' => null,
                    'is_active' => true,
                ]
            );

            $this->command->info("  ✓ Created schedule for Dr. {$doctor->user->name}");
        }

        $this->command->newLine();
        $this->command->info('✅ Clinic Scheduling System Seeded Successfully!');
        $this->command->info('💡 Next steps:');
        $this->command->info('   1. Run: php artisan holidays:sync');
        $this->command->info('   2. Run: php artisan slots:generate');
    }
}
