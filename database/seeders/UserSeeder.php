<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\User;
use App\Support\Role;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $doctor = Doctor::where('doctor_code', 'DOC-20260101-0001')->first();

        User::updateOrCreate(
            ['email' => 'admin@hms.local'],
            [
                'name' => 'System Administrator',
                'password' => 'password',
                'role' => Role::ADMIN,
                'doctor_id' => null,
            ]
        );

        User::updateOrCreate(
            ['email' => 'reception@hms.local'],
            [
                'name' => 'Reception Desk',
                'password' => 'password',
                'role' => Role::RECEPTION,
                'doctor_id' => null,
            ]
        );

        User::updateOrCreate(
            ['email' => 'lab@hms.local'],
            [
                'name' => 'Lab Technician',
                'password' => 'password',
                'role' => Role::LAB,
                'doctor_id' => null,
            ]
        );

        User::updateOrCreate(
            ['email' => 'doctor@hms.local'],
            [
                'name' => 'Dr. James Wilson',
                'password' => 'password',
                'role' => Role::DOCTOR,
                'doctor_id' => $doctor?->id,
            ]
        );
    }
}
