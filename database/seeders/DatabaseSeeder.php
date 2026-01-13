<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ----------------------------
        // Seed Roles first
        // ----------------------------
        $this->call([
            RoleSeeder::class,   // creates admin, doctor, patient roles
            UserSeeder::class,   // creates default users for each role
        ]);

        // ----------------------------
        // Optional: Test User
        // ----------------------------
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
                'role_id' => null, // optionally assign a role if needed
            ]
        );
    }
}
