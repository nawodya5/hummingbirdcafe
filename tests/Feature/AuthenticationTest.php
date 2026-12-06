<?php

use App\Models\User;

it('shows the login page', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Welcome back');
});

it('signs in an admin and redirects to the admin dashboard', function () {
    $admin = User::factory()->admin()->create(['password' => 'password']);

    $response = $this->post(route('login.store'), [
        'email' => $admin->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticatedAs($admin);
});

it('signs in a customer and redirects to the home page', function () {
    $customer = User::factory()->create(['password' => 'password']);

    $response = $this->post(route('login.store'), [
        'email' => $customer->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('home'));
    $this->assertAuthenticatedAs($customer);
});

it('rejects invalid credentials', function () {
    $user = User::factory()->create(['password' => 'password']);

    $response = $this->from(route('login'))->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertRedirect(route('login'));
    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

it('registers a new customer account', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'New Customer',
        'email' => 'new.customer@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect(route('home'));
    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', [
        'email' => 'new.customer@example.com',
        'is_admin' => false,
    ]);
});

it('logs an authenticated user out', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $response->assertRedirect(route('home'));
    $this->assertGuest();
});
