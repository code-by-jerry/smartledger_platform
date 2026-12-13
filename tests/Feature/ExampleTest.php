<?php

use App\Models\User;

it('redirects guests to login and renders dashboard for authenticated users', function () {
    $this->get('/')->assertRedirect('/login');

    $user = User::factory()->create();
    $this->actingAs($user)->get('/')->assertStatus(200);
});
