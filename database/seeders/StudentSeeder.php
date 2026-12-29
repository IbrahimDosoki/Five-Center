<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            [
                'name' => 'Ahmed Hassan',
                'email' => 'ahmed.hassan@five-center.edu',
            ],
            [
                'name' => 'Mona Al-Sayed',
                'email' => 'mona.alsayed@five-center.edu',
            ],
            [
                'name' => 'Khaled Mahmoud',
                'email' => 'khaled.mahmoud@five-center.edu',
            ],
        ];

        foreach ($students as $student) {
            User::firstOrCreate(
                ['email' => $student['email']],
                array_merge($student, [
                    'role' => 'student',
                    'password' => Hash::make('student123'),
                ])
            );
        }

        $this->command->info("Student seeders created successfully.");
    }
}