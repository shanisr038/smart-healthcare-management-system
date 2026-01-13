<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Get roles
        $adminRole = Role::firstWhere('name', 'admin');
        $doctorRole = Role::firstWhere('name', 'doctor');
        $patientRole = Role::firstWhere('name', 'patient');

        // Create admin user if not exists
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'role_id' => $adminRole->id,
            ]
        );

        // Create doctor user if not exists
        User::firstOrCreate(
            ['email' => 'doctor@example.com'],
            [
                'name' => 'Doctor User',
                'password' => bcrypt('password'),
                'role_id' => $doctorRole->id,
            ]
        );

        // Create patient user if not exists
        User::firstOrCreate(
            ['email' => 'patient@example.com'],
            [
                'name' => 'Patient User',
                'password' => bcrypt('password'),
                'role_id' => $patientRole->id,
            ]
        );
    }
}
