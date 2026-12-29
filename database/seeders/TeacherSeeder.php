<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = [
            [
                'name' => 'Dr. Sarah Johnson',
                'email' => 'sarah.johnson@five-center.edu',
            ],
            [
                'name' => 'Prof. Michael Chen',
                'email' => 'michael.chen@five-center.edu',
            ],
            [
                'name' => 'Dr. Emily Rodriguez',
                'email' => 'emily.rodriguez@five-center.edu',
            ],
        ];

        foreach ($teachers as $teacher) {
            User::firstOrCreate(
                ['email' => $teacher['email']],
                array_merge($teacher, [
                    'role' => 'teacher',
                    'password' => Hash::make('teacher123'),
                ])
            );
        }

        $this->command->info("Teacher seeders created successfully.");
    }
}