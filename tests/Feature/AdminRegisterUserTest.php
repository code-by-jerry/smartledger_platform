<?php

use App\Livewire\RegisterUser\Index;
use App\Models\User;
use Livewire\Livewire;

it('blocks non-admin users from register-users page and save action', function () {
    $user = User::factory()->create(['is_admin' => false]);

    $this->actingAs($user)
        ->get(route('register-users'))
        ->assertForbidden();

    Livewire::actingAs($user)
        ->test(Index::class)
        ->assertForbidden();
});

it('allows admin users to create a new user on register-users', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)
        ->get(route('register-users'))
        ->assertOk();

    Livewire::actingAs($admin)
        ->test(Index::class)
        ->set('name', 'Staff Member')
        ->set('email', 'staff@example.com')
        ->set('password', 'password123')
        ->set('password_confirmation', 'password123')
        ->call('save')
        ->assertHasNoErrors();

    expect(User::where('email', 'staff@example.com')->exists())->toBeTrue();
});
