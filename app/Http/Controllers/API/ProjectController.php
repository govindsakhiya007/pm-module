<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController as Controller;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;

use App\Services\ProjectService;

use App\Models\Project;

class ProjectController extends Controller
{
    use AuthorizesRequests;

    protected $projectService;

    public function __construct(ProjectService $projectService) {
        $this->projectService = $projectService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $projects = $this->projectService
            ->getAllProjects(
                $request->all()
            );

        return $this->successResponse(
            'Projects retrieved successfully.',
            ProjectResource::collection($projects)
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectRequest $request)
    {
        $this->authorize('create', Project::class);

        $data = $request->validated();

        $data['company_id'] = $request->user()->company_id;

        $project = $this->projectService->createProject($data);

        return $this->successResponse(
            'Project created successfully.',
            new ProjectResource($project)
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $this->authorize('view', $project);

        return $this->successResponse(
            'Project retrieved successfully.',
            new ProjectResource($project)
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, $id)
    {
        $project = $this->projectService->getProject($id);

        $project = $this->projectService->updateProject($id, $request->validated());

        return $this->successResponse(
            'Project updated successfully.',
            new ProjectResource($project)
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $project = $this->projectService->getProject($id);

        $this->projectService->deleteProject($id);

        return $this->successResponse(
            'Project deleted successfully.'
        );
    }
}
