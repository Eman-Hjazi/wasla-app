<?php

use App\Models\FreelancerProfile;
use App\Models\Project;
use Laravel\Sanctum\Sanctum;

// هذه الطلبات مرسلة بدون Accept: application/json

test('guest gets a 401 JSON response', function () {
    $this->get('/api/v1/freelancer/profile')
        ->assertUnauthorized()
        ->assertJson(['message' => 'Unauthenticated.']);
});

test('invalid data gets a 422 JSON response', function () {
    $project = Project::factory()->create(['status' => 'open']);
    Sanctum::actingAs(FreelancerProfile::factory()->create()->user);

    $this->post("/api/v1/projects/{$project->id}/apply", [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['cover_letter', 'budget', 'estimated_duration']);
});

test('unknown API route gets a 404 JSON response', function () {
    $this->get('/api/v1/unknown')->assertNotFound()->assertJsonStructure(['message']);
});
