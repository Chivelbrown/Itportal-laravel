<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        Course::insert([
            ['code' => 'ITT101', 'name' => 'Introduction to IT', 'credits' => 3, 'prerequisites' => null, 'description' => 'Basic concepts of Information Technology', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'ITT102', 'name' => 'Programming Technique', 'credits' => 3, 'prerequisites' => 'ITT101', 'description' => 'Introduction to programming logic, techniques, and structured problem solving', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'ITT201', 'name' => 'Database Systems', 'credits' => 3, 'prerequisites' => 'ITT102', 'description' => 'Introduction to relational databases and SQL', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'ITT202', 'name' => 'Cloud Computing', 'credits' => 3, 'prerequisites' => 'ITT101', 'description' => 'Overview of cloud computing concepts.', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'ITT203', 'name' => 'Internet Authoring II', 'credits' => 3, 'prerequisites' => 'ITT102', 'description' => 'Building dynamic websites and applications.', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'ITT204', 'name' => 'Systems Analysis', 'credits' => 3, 'prerequisites' => 'ITT101', 'description' => 'Principles of systems analysis and design', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'ITT301', 'name' => 'Software Engineering', 'credits' => 4, 'prerequisites' => 'ITT201', 'description' => 'Advanced software development methodologies', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'ITT302', 'name' => 'Computer Security', 'credits' => 3, 'prerequisites' => 'ITT202', 'description' => 'Core computer security concepts.', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'ITT303', 'name' => 'Mobile App Development', 'credits' => 4, 'prerequisites' => 'ITT203', 'description' => 'Building apps for mobile devices', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'ITT307', 'name' => 'Project Management', 'credits' => 3, 'prerequisites' => 'ITT204', 'description' => 'Techniques for managing IT projects', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}