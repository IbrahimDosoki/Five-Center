<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AssistantSeeder extends Seeder
{
    public function run(): void
    {
        $assistants = [
            [
                'name' => 'Assistant One',
                'email' => 'assistant1@five-center.edu',
            ],
            [
                'name' => 'Assistant Two',
                'email' => 'assistant2@five-center.edu',
            ],
            [
                'name' => 'Assistant Three',
                'email' => 'assistant3@five-center.edu',
            ],
        ];

        foreach ($assistants as $assistant) {
            User::firstOrCreate(
                ['email' => $assistant['email']],
                array_merge($assistant, [
                    'role' => 'assistant',
                    'password' => Hash::make('assistant123'),
                ])
            );
        }

        $this->command->info("Assistant seeders created successfully.");
    }
}