<?php

namespace App\Http\Controllers\API\V1;

use App\Models\Project;
use Illuminate\Http\Request;
use App\Http\Traits\ApiResponse;
use App\Services\ProjectService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\ProjectCollection;
use App\Http\Resources\Freelancer\ProjectResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Requests\API\V1\ClientProfile\Project\StoreProjectRequest;
use App\Http\Requests\API\V1\ClientProfile\Project\UpdateProjectRequest;

class ProjectController extends Controller
{
    use ApiResponse;
    use AuthorizesRequests;
    protected ProjectService $service;

    public function __construct(ProjectService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'budget_min', 'budget_max', 'experience_level', 'skills']);

        $projects = $this->service->getAllProjects($filters);

        $projectsCollection = new ProjectCollection($projects);

        return $this->successResponse(
            $projectsCollection,
            'Projects retrieved successfully',
            200
        );
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);

        $project = $this->service->loadRelations($project);
        return $this->successResponse(new ProjectResource($project), 'Project retrieved successfully');
    }

    public function store(StoreProjectRequest $request)
    {
        $project = $this->service->createProject(Auth::user(), $request->validated());
        return $this->successResponse(new ProjectResource($project), 'Project created successfully', 201);
    }

    public function update(UpdateProjectRequest $request, Project $project)
    {
        $this->authorize('update', $project);

        $project = $this->service->updateProject($project, $request->validated());
        return $this->successResponse(new ProjectResource($project), 'Project updated successfully');
    }

    public function complete(Project $project)
    {
        $this->authorize('complete', $project);

        $project = $this->service->completeProject($project);

        return $this->successResponse(new ProjectResource($project), 'Project completed successfully');
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        $this->service->deleteProject($project);
        return $this->successResponse(null, 'Project deleted successfully');
    }
}
