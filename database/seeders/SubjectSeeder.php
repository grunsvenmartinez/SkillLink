<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Course codes and names a student can search for.
     */
    public function run(): void
    {
        $subjects = [
            ['course_code' => 'CS101', 'name' => 'Introduction to Computing'],
            ['course_code' => 'CS102', 'name' => 'Computer Programming 1'],
            ['course_code' => 'CS201', 'name' => 'Data Structures and Algorithms'],
            ['course_code' => 'CS202', 'name' => 'Object-Oriented Programming'],
            ['course_code' => 'IT210', 'name' => 'Database Management Systems'],
            ['course_code' => 'IT220', 'name' => 'Web Systems and Technologies'],
            ['course_code' => 'MATH101', 'name' => 'Calculus 1'],
            ['course_code' => 'MATH102', 'name' => 'Discrete Mathematics'],
            ['course_code' => 'NET201', 'name' => 'Computer Networks'],
            ['course_code' => 'SE301', 'name' => 'Software Engineering'],
        ];

        foreach ($subjects as $subject) {
            Subject::updateOrCreate(
                ['course_code' => $subject['course_code']],
                ['name' => $subject['name'], 'is_active' => true]
            );
        }

        $this->command->info('Subjects seeded: '.Subject::count());
    }
}
