<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->create([
            'name' => 'Campus Student',
            'email' => 'student@campus.local',
            'phone' => '+910000000001',
            'role' => User::ROLE_STUDENT,
            'password' => Hash::make('password'),
        ]);

        User::query()->create([
            'name' => 'Safety Officer',
            'email' => 'officer@campus.local',
            'phone' => '+910000000002',
            'role' => User::ROLE_SAFETY_OFFICER,
            'password' => Hash::make('password'),
        ]);

        User::query()->create([
            'name' => 'Campus Admin',
            'email' => 'admin@campus.local',
            'phone' => '+910000000003',
            'role' => User::ROLE_ADMIN,
            'password' => Hash::make('password'),
        ]);

        $this->call([
            ReportSeeder::class,
        ]);
    }
}
