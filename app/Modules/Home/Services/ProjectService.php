<?php

namespace Modules\Home\Services;

use App\Core\Enums\ProjectApplicationStatusEnum;
use App\Core\Enums\ProjectStatusEnum;
use App\Modules\Home\Models\Project;
use App\Modules\Home\Models\ProjectApplication;

class ProjectService
{
    public function getApprovedProjects(int $limit = 3 )
    {
        $query = Project::where('status', ProjectStatusEnum::APPROVED->value)
            ->orderByDesc('created_at');

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get();
    }

    public function getApprovedProjectById(int $id)
    {
        $project = Project::where('id', $id)
            ->where('status', ProjectStatusEnum::APPROVED->value)
            ->first();

        if (!$project) {
            throw new \Exception('Project not found');
        }

        return $project;
    }

    public function applyToProject(int $projectId, string $userId, ?string $notes = null)
    {
        $project = $this->getApprovedProjectById($projectId);

        if (ProjectApplication::where('project_id', $project->id)
            ->where('user_id', $userId)
            ->exists()) {
            throw new \Exception('You have already applied to this project');
        }

        return ProjectApplication::create([
            'project_id' => $project->id,
            'user_id' => $userId,
            'notes' => $notes,
            'status' => ProjectApplicationStatusEnum::PENDING->value,
            'submitted_at' => now(),
        ]);
    }
}
