<?php

use App\Enums\ProjectStatus;
use App\Enums\ProposalStatus;
use App\Models\ClientProfile;
use App\Models\FreelancerProfile;
use App\Models\Project;
use App\Models\Proposal;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

test('a project goes from accepted proposal to completed to reviewed', function () {
    $project = Project::factory()->create(['status' => 'open']);
    $accepted = Proposal::factory()->create(['project_id' => $project->id, 'status' => 'pending']);
    $other = Proposal::factory()->create(['project_id' => $project->id, 'status' => 'pending']);

    Sanctum::actingAs($project->clientProfile->user);

    $this->putJson("/api/v1/proposal/{$accepted->id}/accept")->assertOk();
    expect($accepted->fresh()->status)->toBe(ProposalStatus::Accepted)
        ->and($other->fresh()->status)->toBe(ProposalStatus::Rejected)
        ->and($project->fresh()->status)->toBe(ProjectStatus::InProgress)
        ->and($project->fresh()->freelancer_profile_id)->toBe($accepted->freelancer_profile_id);

    $this->putJson("/api/v1/proposal/{$other->id}/accept")->assertStatus(400);

    $this->putJson("/api/v1/projects/{$project->id}/complete")->assertOk();
    expect($project->fresh()->status)->toBe(ProjectStatus::Completed)
        ->and($project->fresh()->completed_at)->toBe(now()->toDateString());

    $this->postJson("/api/v1/projects/{$project->id}/reviews", ['rating' => 5])->assertCreated();
});

test('client cannot complete a project that is still open', function () {
    $project = Project::factory()->create(['status' => 'open']);
    Sanctum::actingAs($project->clientProfile->user);

    $this->putJson("/api/v1/projects/{$project->id}/complete")->assertForbidden();
});

test('client cannot accept proposals or complete projects of another client', function () {
    $project = Project::factory()->create(['status' => 'open']);
    $proposal = Proposal::factory()->create(['project_id' => $project->id, 'status' => 'pending']);
    $running = Project::factory()->create(['status' => 'in-progress']);

    Sanctum::actingAs(ClientProfile::factory()->create()->user);

    $this->putJson("/api/v1/proposal/{$proposal->id}/accept")->assertForbidden();
    $this->putJson("/api/v1/projects/{$running->id}/complete")->assertForbidden();
});

test('freelancer can delete a pending proposal but not an accepted one', function () {
    $freelancer = FreelancerProfile::factory()->create();
    $pending = Proposal::factory()->create(['freelancer_profile_id' => $freelancer->id, 'status' => 'pending']);
    $accepted = Proposal::factory()->create(['freelancer_profile_id' => $freelancer->id, 'status' => 'accepted']);

    Sanctum::actingAs($freelancer->user);

    $this->deleteJson("/api/v1/freelancer/proposals/{$pending->id}")->assertOk();
    $this->deleteJson("/api/v1/freelancer/proposals/{$accepted->id}")->assertForbidden();
});

test('freelancer can update the duration and replace the attachment', function () {
    Storage::fake('public');
    Storage::disk('public')->put('attachments/old.pdf', 'old');

    $proposal = Proposal::factory()->create([
        'project_id' => Project::factory()->create(['status' => 'open'])->id,
        'attachment' => 'attachments/old.pdf',
        'status' => 'pending',
    ]);
    Sanctum::actingAs($proposal->freelancerProfile->user);

    $this->putJson("/api/v1/freelancer/proposals/{$proposal->id}", [
        'estimated_duration' => '3 weeks',
        'attachment' => UploadedFile::fake()->create('new.pdf', 50, 'application/pdf'),
    ])->assertOk();

    expect($proposal->fresh()->estimated_duration)->toBe('3 weeks');
    Storage::disk('public')->assertExists($proposal->fresh()->attachment);
    Storage::disk('public')->assertMissing('attachments/old.pdf');
});

test('the database blocks a duplicate proposal', function () {
    $proposal = Proposal::factory()->create();

    Proposal::factory()->create([
        'project_id' => $proposal->project_id,
        'freelancer_profile_id' => $proposal->freelancer_profile_id,
    ]);
})->throws(UniqueConstraintViolationException::class);

test('client can update the experience level of an open project', function () {
    $project = Project::factory()->create(['status' => 'open']);
    Sanctum::actingAs($project->clientProfile->user);

    $this->putJson("/api/v1/projects/{$project->id}", ['experience_level' => 'expert'])->assertOk();
});
