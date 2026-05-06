<?php

namespace Modules\Home\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use Modules\Home\Http\Requests\ApplyProjectRequest;
use App\Modules\Home\Http\Resources\ProjectResource;
use Modules\Home\Services\ProjectService;

class ProjectController extends Controller
{
    protected ProjectService $projectService;

    public function __construct(ProjectService $projectService)
    {
        $this->projectService = $projectService;
    }

    public function index()
    {
        try {
            $projects = $this->projectService->getApprovedProjects();
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve projects: ' . $e->getMessage(), 500);
        }

        return $this->successResponse(
            ProjectResource::collection($projects),
            'Projects retrieved successfully'
        );
    }

    public function show(int $id)
    {
        try {
            $project = $this->projectService->getApprovedProjectById($id);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 404);
        }

        return $this->successResponse(
            new ProjectResource($project),
            'Project retrieved successfully'
        );
    }

    public function apply(ApplyProjectRequest $request, int $id)
    {
        $user = auth('api')->user();

        if (!$user) {
            return $this->errorResponse('Authentication required', 401);
        }

        try {
            $application = $this->projectService->applyToProject(
                $id,
                $user->id,
                $request->input('notes')
            );
        } catch (\Exception $e) {
            $statusCode = str_contains($e->getMessage(), 'already applied') ? 409 : 422;
            return $this->errorResponse($e->getMessage(), $statusCode);
        }

        return $this->successResponse(
            [
                'application_id' => $application->id,
                'status' => $application->status,
                'submitted_at' => $application->submitted_at,
            ],
            'Project application submitted successfully',
            201
        );
    }
}
