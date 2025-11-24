<?php

use App\Models\Address;
use App\Models\User;

test('users page uses correct inertia component', function () {
    $this->get(route('users.index'))
        ->assertInertia(fn ($page) => $page->component('Users/Index'))
        ->assertStatus(200);
});

test('user can be created with valid data', function () {
    $this->post(route('users.store'), [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'john.doe@example.com',
        'country' => 'USA',
        'city' => 'New York',
        'post_code' => '10001',
        'street' => '123 Main St',
    ])
        ->assertRedirect(route('users.index'))
        ->assertSessionHas('success', 'User created successfully.');

    $this->assertDatabaseHas('users', [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'john.doe@example.com',
    ]);
    $this->assertDatabaseHas('addresses', [
        'user_id' => User::whereEmail('john.doe@example.com')->first()->id,
        'country' => 'USA',
        'city' => 'New York',
        'post_code' => '10001',
        'street' => '123 Main St',
    ]);
});

test('user creation fails with invalid data', function () {
    $this->post(route('users.store'), [
        'first_name' => '',
        'last_name' => '',
        'email' => 'invalid-email',
    ])
        ->assertSessionHasErrors(['first_name', 'last_name', 'email']);
});

test('user creation requires unique email', function () {
    User::factory()->create(['email' => 'existing@example.com']);

    $this->post(route('users.store'), [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'existing@example.com',
        'country' => 'USA',
        'city' => 'New York',
        'post_code' => '10001',
        'street' => '123 Main St',
    ])
        ->assertSessionHasErrors(['email']);
});

test('user can be updated with valid data', function () {
    $user = User::factory()
        ->has(Address::factory())
        ->create();

    $this->put(route('users.update', $user), [
        'first_name' => 'Jane',
        'last_name' => 'Smith',
        'email' => 'jane.smith@example.com',
        'country' => 'Canada',
        'city' => 'Toronto',
        'post_code' => 'M5V 3A8',
        'street' => '456 Maple Ave',
    ])
        ->assertRedirect(route('users.index'))
        ->assertSessionHas('success', 'User updated successfully.');

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'first_name' => 'Jane',
        'last_name' => 'Smith',
        'email' => 'jane.smith@example.com',
    ]);
    $this->assertDatabaseHas('addresses', [
        'user_id' => $user->id,
        'country' => 'Canada',
        'city' => 'Toronto',
        'post_code' => 'M5V 3A8',
        'street' => '456 Maple Ave',
    ]);
});

test('user update fails with invalid data', function () {
    $user = User::factory()
        ->has(Address::factory())
        ->create();

    $response = $this->put(route('users.update', $user), [
        'first_name' => '',
        'last_name' => '',
        'email' => 'invalid-email',
    ]);

    $response->assertSessionHasErrors(['first_name', 'last_name', 'email']);
});
