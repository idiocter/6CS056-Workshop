<?php

use App\Models\User;

test('the admin dashboard redirects guests to login', function () {
    $this->get('/admin')->assertRedirectToRoute('login');
});

test('the admin dashboard forbids regular users', function () {
    $user = User::factory()->make(['role' => 'user']);

    $this->actingAs($user)->get('/admin')->assertForbidden();
});

test('the admin dashboard greets administrators and links back to their dashboard', function () {
    $admin = User::factory()->make(['name' => 'Admin <Example>', 'role' => 'admin']);

    $this->actingAs($admin)->get('/admin')
        ->assertOk()
        ->assertSee('Hello, Admin <Example>!')
        ->assertDontSee('Admin <Example>', false)
        ->assertSee(route('dashboard'));
});

test('the regular dashboard links administrators to the admin dashboard', function () {
    $admin = User::factory()->make(['role' => 'admin']);

    $this->actingAs($admin)->get(route('dashboard'))
        ->assertOk()
        ->assertSee(route('admin.dashboard'));
});
