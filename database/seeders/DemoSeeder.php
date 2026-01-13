<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\DoctorProfile;

class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Admin user
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role_id' => Role::where('name','admin')->first()->id
        ]);

        // Add doctors
        User::factory(5)->create()->each(function($doctor){
            $doctor->role_id = Role::where('name','doctor')->first()->id;
            $doctor->save();

            DoctorProfile::create([
                'user_id'=>$doctor->id,
                'specialization'=>'Cardiology',
                'experience'=>5
            ]);
        });

        // Add patients
        User::factory(10)->create()->each(function($patient){
            $patient->role_id = Role::where('name','patient')->first()->id;
            $patient->save();
        });
    }
}
