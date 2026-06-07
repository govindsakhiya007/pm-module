<?php

namespace App\Services;

use App\Repositories\ProjectRepository;
use App\Models\Project;

class ProjectService
{
    protected $projectRepository;

    public function __construct(
        ProjectRepository $projectRepository
    ) {
        $this->projectRepository = $projectRepository;
    }

    public function getAllProjects($filters)
    {
        return $this->projectRepository->getAll($filters);
    }

    public function getProject($id)
    {
        return $this
            ->projectRepository
            ->findById($id);
    }

    public function createProject(array $data)
    {
        return $this->projectRepository->create($data);
    }

    public function updateProject(
        $id,
        array $data
    ) {
        return $this->projectRepository->update($id, $data);
    }

    public function deleteProject($id)
    {
        return $this->projectRepository->delete($id);
    }
}