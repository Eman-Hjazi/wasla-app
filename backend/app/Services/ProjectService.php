<?php

namespace App\Services;

use App\Enums\ProjectStatus;
use App\Models\User;
use App\Models\Project;
use Illuminate\Support\Facades\DB;

class ProjectService
{

    public function getAllProjects(array $filters = [])
    {
        return Project::with(['clientProfile.user', 'skills', 'review'])
            ->withCount('proposals')
            ->where('status', ProjectStatus::Open->value)
            ->filter($filters)
            ->latest()
            ->paginate(10);
    }


    public function loadRelations(Project $project)
    {
        return $project->load([
            'clientProfile.user',
            'freelancerProfile.user',
            'skills',
            'review',
            'proposals.freelancerProfile.user',
        ]);
    }

    public function createProject(User $user, array $data): Project
    {
        return DB::transaction(function () use ($user, $data) {
            $project = $user->clientProfile->projects()->create($data);


            $project->skills()->sync($data['skills'] ?? []);

            return $project->load('skills', 'clientProfile');
        });
    }


    public function updateProject(Project $project, array $data): Project
    {
        return DB::transaction(function () use ($project, $data) {
            $project->update($data);
            if (isset($data['skills'])) {
                $project->skills()->sync($data['skills']);
            }
            return $this->loadRelations($project);
        });
    }


    public function completeProject(Project $project): Project
    {
        $project->update(['status' => ProjectStatus::Completed]);

        return $this->loadRelations($project);
    }


    public function deleteProject(Project $project): void
    {
        $project->delete();
    }
}
