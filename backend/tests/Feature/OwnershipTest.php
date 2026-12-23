<?php

use App\Models\ClientProfile;
use App\Models\FreelancerProfile;
use App\Models\Project;
use App\Models\Proposal;
use Laravel\Sanctum\Sanctum;

dataset('profile records', [
    'certification' => ['certifications', 'certifications', ['certification_name' => 'Laravel', 'issuer' => 'Test', 'date_obtained' => '2024-01-01']],
    'education' => ['educations', 'educations', ['university' => 'Al-Azhar', 'degree' => 'BSc', 'field' => 'Engineering', 'from' => 2018, 'to' => 2023]],
    'social link' => ['socialLinks', 'social-links', ['platform_name' => 'GitHub', 'url' => 'https://github.com/test']],
]);

test('freelancer cannot delete another freelancer record', function ($relation, $endpoint, $data) {
    $record = FreelancerProfile::factory()->create()->$relation()->create($data);

    Sanctum::actingAs(FreelancerProfile::factory()->create()->user);

    $this->deleteJson("/api/v1/freelancer/{$endpoint}/{$record->id}")->assertNotFound();
    $this->assertModelExists($record);
})->with('profile records');

test('freelancer can delete their own record', function ($relation, $endpoint, $data) {
    $freelancer = FreelancerProfile::factory()->create();
    $record = $freelancer->$relation()->create($data);

    Sanctum::actingAs($freelancer->user);

    $this->deleteJson("/api/v1/freelancer/{$endpoint}/{$record->id}")->assertOk();
    $this->assertModelMissing($record);
})->with('profile records');

test('public project list shows the proposals count but not the proposals', function () {
    $project = Project::factory()->create(['status' => 'open']);
    Proposal::factory()->create(['project_id' => $project->id, 'cover_letter' => 'private letter']);

    $this->getJson('/api/v1/projects')
        ->assertOk()
        ->assertJsonPath('data.data.0.proposals_count', 1)
        ->assertJsonMissingPath('data.data.0.proposals')
        ->assertDontSee('private letter');
});

test('only the project owner sees its proposals', function () {
    $project = Project::factory()->create(['status' => 'open']);
    Proposal::factory()->create(['project_id' => $project->id, 'cover_letter' => 'private letter']);

    Sanctum::actingAs(ClientProfile::factory()->create()->user);
    $this->getJson("/api/v1/projects/{$project->id}")->assertOk()->assertDontSee('private letter');

    Sanctum::actingAs($project->clientProfile->user);
    $this->getJson("/api/v1/projects/{$project->id}")->assertOk()->assertSee('private letter');
    $this->getJson('/api/v1/client/profile')->assertOk()->assertSee('private letter');
});

test('client cannot open another client project that is no longer open', function () {
    $project = Project::factory()->create(['status' => 'in-progress']);

    Sanctum::actingAs(ClientProfile::factory()->create()->user);

    $this->getJson("/api/v1/projects/{$project->id}")->assertForbidden();
});
