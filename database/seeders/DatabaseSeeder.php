<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@clinic.test'],
            [
                'name' => 'Clinic Admin',
                'role' => User::ROLE_ADMIN,
                'password' => 'password123',
            ]
        );

        User::updateOrCreate(
            ['email' => 'doctor@clinic.test'],
            [
                'name' => 'Dr Test Doctor',
                'role' => User::ROLE_DOCTOR,
                'password' => 'password123',
            ]
        );

        User::updateOrCreate(
            ['email' => 'patient@clinic.test'],
            [
                'name' => 'Test Patient Two',
                'role' => User::ROLE_PATIENT,
                'password' => 'password123',
            ]
        );
    }
}