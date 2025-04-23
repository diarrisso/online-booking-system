<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('users')->insert([
            'name' => 'Admin User',
            'email' => 'masingacite@gmail.com',
            'password' => Hash::make('password76'),
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ]);

        $usersToCreate = 10;

        for ($i = 0; $i < $usersToCreate; $i++) {
            DB::table('users')->insert([
                'name' => 'User ' . ($i + 1),
                'email' => 'user' . ($i + 1) . '@example.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'remember_token' => Str::random(10),
            ]);
        }

        $this->command->info($usersToCreate + 1 . ' users created successfully.');
    }
}
