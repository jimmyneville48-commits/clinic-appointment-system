<?php

namespace Database\Seeders;

use App\Models\Availability;
use App\Models\Doctor;
use App\Models\Specialty;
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

        $doctorUser = User::updateOrCreate(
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

        $cardiology = Specialty::firstOrCreate(['name' => 'Cardiology']);
        Specialty::firstOrCreate(['name' => 'Pediatrics']);
        Specialty::firstOrCreate(['name' => 'Dermatology']);

        $doctor = Doctor::updateOrCreate(
            ['user_id' => $doctorUser->id],
            ['specialty_id' => $cardiology->id, 'consultation_duration' => 30]
        );

        // The demo doctor works from Monday to Friday, 08:00 to 12:00.
        foreach ([1, 2, 3, 4, 5] as $day) {
            Availability::firstOrCreate([
                'doctor_id' => $doctor->id,
                'day_of_week' => $day,
                'start_time' => '08:00',
                'end_time' => '12:00',
            ]);
        }
    }
}