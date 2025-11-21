<?php

namespace Database\Seeders;

use App\Models\Staff;
use App\Models\StaffLeave;
use App\Models\StaffLeaveBalance;
use App\Models\User;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating staff members...');

        // Create specific staff members with known positions
        $staffData = [
            [
                'first_name' => 'Marie',
                'last_name' => 'Dupont',
                'position' => 'nurse',
                'employment_type' => 'full_time',
                'email' => 'marie.dupont@cabinet.com',
            ],
            [
                'first_name' => 'Sophie',
                'last_name' => 'Martin',
                'position' => 'receptionist',
                'employment_type' => 'full_time',
                'email' => 'sophie.martin@cabinet.com',
            ],
            [
                'first_name' => 'Pierre',
                'last_name' => 'Bernard',
                'position' => 'lab_technician',
                'employment_type' => 'full_time',
                'email' => 'pierre.bernard@cabinet.com',
            ],
            [
                'first_name' => 'Claire',
                'last_name' => 'Petit',
                'position' => 'nurse',
                'employment_type' => 'part_time',
                'email' => 'claire.petit@cabinet.com',
            ],
            [
                'first_name' => 'Jean',
                'last_name' => 'Moreau',
                'position' => 'maintenance',
                'employment_type' => 'full_time',
                'email' => 'jean.moreau@cabinet.com',
            ],
        ];

        foreach ($staffData as $data) {
            // Create or find user account for staff member
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['first_name'].' '.$data['last_name'],
                    'email_verified_at' => now(),
                    'password' => bcrypt('password'),
                ]
            );

            // Create or find staff record
            $staff = Staff::firstOrCreate(
                ['email' => $data['email']],
                [
                    'user_id' => $user->id,
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'position' => $data['position'],
                    'employment_type' => $data['employment_type'],
                    'status' => 'active',
                    'employee_number' => 'EMP-'.str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT),
                    'hire_date' => now()->subMonths(rand(1, 24)),
                ]
            );

            // Create leave balances for current year
            $this->createLeaveBalances($staff);

            $this->command->info("  - Created staff: {$staff->full_name} ({$data['position']})");
        }

        // Create additional random staff
        $randomStaff = Staff::factory()->count(5)->active()->create();

        foreach ($randomStaff as $staff) {
            $this->createLeaveBalances($staff);
        }

        $this->command->info('  - Created 5 additional random staff members');

        // Create some leave requests
        $this->createSampleLeaves();

        $this->command->info('Staff seeding completed!');
    }

    /**
     * Create default leave balances for a staff member
     */
    private function createLeaveBalances(Staff $staff): void
    {
        $year = now()->year;
        $leaveTypes = [
            'vacation' => 25,
            'sick_leave' => 15,
            'compensatory' => 10,
        ];

        foreach ($leaveTypes as $type => $days) {
            StaffLeaveBalance::firstOrCreate(
                [
                    'staff_id' => $staff->id,
                    'year' => $year,
                    'leave_type' => $type,
                ],
                [
                    'total_days' => $days,
                    'used_days' => 0,
                    'remaining_days' => $days,
                    'carried_over' => 0,
                ]
            );
        }
    }

    /**
     * Create sample leave requests
     */
    private function createSampleLeaves(): void
    {
        $staff = Staff::query()->active()->get();

        if ($staff->isEmpty()) {
            return;
        }

        // Create pending leaves
        StaffLeave::factory()
            ->count(3)
            ->pending()
            ->recycle($staff)
            ->create();

        // Create approved leaves
        StaffLeave::factory()
            ->count(4)
            ->approved()
            ->recycle($staff)
            ->create();

        // Create rejected leaves
        StaffLeave::factory()
            ->count(2)
            ->rejected()
            ->recycle($staff)
            ->create();

        $this->command->info('  - Created sample leave requests (3 pending, 4 approved, 2 rejected)');
    }
}
