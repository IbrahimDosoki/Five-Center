<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $name = config('admin.name');
        $email = config('admin.email');
        $password = config('admin.password');

        if (empty($email) || empty($password)) {
            $this->command->error('ADMIN_EMAIL and ADMIN_PASSWORD must be set in your .env file.');

            return;
        }

        $user = User::firstOrNew(['email' => $email]);

        if ($user->exists) {
            $this->command->info("Admin user with email [{$email}] already exists. Nothing was changed.");

            return;
        }

        $user->forceFill([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $user->save();

        $this->command->info("Admin user [{$email}] created.");
    }
}
