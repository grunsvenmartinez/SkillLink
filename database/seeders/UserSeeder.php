<?php

namespace Database\Seeders;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Demo accounts. Every seeded account uses the password "password".
     * Adviser accounts only ever come from here, never from registration.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        User::updateOrCreate(
            ['email' => 'adviser@skillink.test'],
            [
                'name' => 'Dr. Elena Bautista',
                'password' => $password,
                'role' => User::ROLE_ADVISER,
                'headline' => 'Academic Adviser, College of Computing',
                'bio' => 'Monitors tutoring activity and reviews tutor performance reports.',
                'is_active' => true,
            ]
        );

        $tutors = [
            [
                'name' => 'Maria Santos',
                'email' => 'maria.santos@skillink.test',
                'headline' => '4th year BSIT · Databases and web systems',
                'bio' => 'I tutor database design and web development. Bring your ERD or a broken query and we will fix it together.',
                'subjects' => ['IT210', 'IT220', 'CS202'],
            ],
            [
                'name' => 'Paolo Reyes',
                'email' => 'paolo.reyes@skillink.test',
                'headline' => '3rd year BSCS · Algorithms and discrete math',
                'bio' => 'Data structures, algorithm analysis and discrete mathematics. I focus on problem-solving drills before exams.',
                'subjects' => ['CS201', 'MATH102'],
            ],
            [
                'name' => 'Angela Cruz',
                'email' => 'angela.cruz@skillink.test',
                'headline' => '4th year BS Math · Calculus and programming',
                'bio' => 'Calculus and programming fundamentals. We work through step-by-step solutions until the method clicks.',
                'subjects' => ['MATH101', 'MATH102', 'CS102'],
            ],
            [
                'name' => 'Miguel Dela Torre',
                'email' => 'miguel.delatorre@skillink.test',
                'headline' => '3rd year BSIT · Networking and programming',
                'bio' => 'Computer networks, subnetting and introductory programming. Hands-on practice with real lab exercises.',
                'subjects' => ['CS101', 'CS102', 'NET201'],
            ],
        ];

        foreach ($tutors as $tutor) {
            $user = User::updateOrCreate(
                ['email' => $tutor['email']],
                [
                    'name' => $tutor['name'],
                    'password' => $password,
                    'role' => User::ROLE_TUTOR,
                    'headline' => $tutor['headline'],
                    'bio' => $tutor['bio'],
                    'is_active' => true,
                ]
            );

            $subjectIds = Subject::whereIn('course_code', $tutor['subjects'])->pluck('id');
            $user->subjects()->sync($subjectIds);
        }

        $students = [
            ['name' => 'Bea Lopez', 'email' => 'bea.lopez@skillink.test'],
            ['name' => 'Ken Tan', 'email' => 'ken.tan@skillink.test'],
            ['name' => 'Rica Mendoza', 'email' => 'rica.mendoza@skillink.test'],
            ['name' => 'Sam Villanueva', 'email' => 'sam.villanueva@skillink.test'],
            ['name' => 'Nina Ocampo', 'email' => 'nina.ocampo@skillink.test'],
        ];

        foreach ($students as $student) {
            User::updateOrCreate(
                ['email' => $student['email']],
                [
                    'name' => $student['name'],
                    'password' => $password,
                    'role' => User::ROLE_STUDENT,
                    'is_active' => true,
                ]
            );
        }

        $this->command->info('Users seeded: '.User::count().' (tutors: '.User::where('role', User::ROLE_TUTOR)->count().')');
    }
}
