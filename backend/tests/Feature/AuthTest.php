<?php

use App\Models\User;

test('login is blocked after five wrong attempts for the same email', function () {
    User::factory()->create(['email' => 'eman@example.com', 'role' => 'client']);
    $wrong = ['email' => 'eman@example.com', 'password' => 'wrong-password'];

    foreach (range(1, 5) as $attempt) {
        $this->postJson('/api/v1/login', $wrong)->assertUnauthorized();
    }

    $this->postJson('/api/v1/login', $wrong)->assertTooManyRequests();
    $this->postJson('/api/v1/login', ['email' => 'other@example.com', 'password' => 'wrong-password'])->assertUnauthorized();
});

test('users can register and log in as a freelancer or a client', function (string $role) {
    $data = ['name' => 'Test', 'email' => 'new@example.com', 'password' => 'password123', 'password_confirmation' => 'password123', 'role' => $role];

    $this->postJson('/api/v1/register', $data)->assertCreated();
    $this->postJson('/api/v1/login', $data)->assertOk()->assertJsonStructure(['data' => ['access_token']]);
})->with(['freelancer', 'client']);

test('users cannot register with the support role', function () {
    $this->postJson('/api/v1/register', [
        'name' => 'Test', 'email' => 'new@example.com', 'password' => 'password123', 'password_confirmation' => 'password123', 'role' => 'support',
    ])->assertUnprocessable();
});
