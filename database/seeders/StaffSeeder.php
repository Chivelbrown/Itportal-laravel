<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Staff;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        Staff::insert([
            ['name' => 'Dr.Donna Levy-Brown', 'position' => 'Head of Department', 'phone' => '658-3291', 'email' => 'donna.lbrown@myschool.edu.jm', 'photo' => 'donna.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Mrs. Nicola Barrett ', 'position' => 'Senior Lecturer', 'phone' => '659-4042', 'email' => 'n.barrett@myschool.edu.jm', 'photo' => 'nicola.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Mr. Shane Lee', 'position' => 'Lecturer', 'phone' => '655-3812', 'email' => 'shane.lee@myshool.edu.jm', 'photo' => 'shane.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Dr. Brian Minott', 'position' => 'Database Specialist', 'phone' => '654-2002', 'email' => 'brain.minott@myschool.edu.jm', 'photo' => 'brian.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Ms. Kameela Brown', 'position' => 'Network Administrator', 'phone' => '651-4556', 'email' => 'kam.brown@myschool.edu.jm', 'photo' => 'kam.jpg', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}