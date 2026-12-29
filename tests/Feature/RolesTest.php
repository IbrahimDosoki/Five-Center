<?php

use App\Models\User;

test('each role opens its own dashboard', function () {
    foreach (['admin', 'teacher', 'assistant', 'student'] as $role) {
        $user = User::factory()->create(['role' => $role]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertRedirect(route($role.'.dashboard'));
        $this->get(route($role.'.dashboard'))->assertOk();
    }
});

test('each role gets a 403 on the other role dashboards', function () {
    foreach (['admin', 'teacher', 'assistant', 'student'] as $role) {
        $user = User::factory()->create(['role' => $role]);

        foreach (['admin', 'teacher', 'assistant', 'student'] as $other) {
            if ($role === $other) {
                continue;
            }

            $this->actingAs($user)->get(route($other.'.dashboard'))->assertForbidden();
        }
    }
});

test('a guest is redirected to login when accessing a role dashboard', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
});

test('an inactive user cannot log in', function () {
    $user = User::factory()->create(['role' => 'admin', 'is_active' => false]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('registration with role=admin still creates a student', function () {
    $this->post('/register', [
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'admin',
    ]);

    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', [
        'email' => 'admin@example.com',
        'role' => 'student',
    ]);
});
