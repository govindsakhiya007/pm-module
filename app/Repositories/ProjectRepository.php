<?php

namespace App\Repositories;

use App\Repositories\Interfaces\ProjectRepositoryInterface;

use App\Models\Project;

class ProjectRepository implements ProjectRepositoryInterface
{
    private function getCompanyId()
    {
        return auth()->user()->company_id;
    }

    /*
    |--------------------------------------------------------------------------
    | Get All Projects
    |--------------------------------------------------------------------------
    */
    public function getAll($filters = [])
    {
        $query = Project::query()
            ->where('company_id', $this->getCompanyId())
            ->with([
                'manager:id,name,email',
                'users:id,name,email'
            ])
            ->withCount('tasks');

        /*
        |--------------------------------------------------------------------------
        | RBAC
        |--------------------------------------------------------------------------
        */
        $user = auth()->user();
        if ($user->role === 'manager') {
            $query->where('project_manager_id', $user->id);
        }

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if (!empty($filters['search'])) {
            $query->where('project_name', 'like', '%' . $filters['search'] . '%');
        }

        /*
        |--------------------------------------------------------------------------
        | Status Filter
        |--------------------------------------------------------------------------
        */
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        /*
        |--------------------------------------------------------------------------
        | Manager Filter
        |--------------------------------------------------------------------------
        */
        if (!empty($filters['manager_id'])) {
            $query->where('project_manager_id', $filters['manager_id']);
        }

        /*
        |--------------------------------------------------------------------------
        | Date Range Filter
        |--------------------------------------------------------------------------
        */

        if (!empty($filters['date_from'])) {
            $query->whereDate('start_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('end_date', '<=', $filters['date_to']);
        }

        return $query
            ->latest()
            ->paginate($filters['per_page'] ?? 10);
    }

    /*
    |--------------------------------------------------------------------------
    | Get Single Project
    |--------------------------------------------------------------------------
    */

    public function findById($id)
    {
        return Project::query()
            ->where('company_id', $this->getCompanyId())
            ->with([
                'manager',
                'users',
                'tasks.employee'
            ])
            ->withCount(
                'tasks'
            )
            ->findOrFail(
                $id
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Create Project
    |--------------------------------------------------------------------------
    */

    public function create(array $data)
    {
        $data['company_id'] = $this->getCompanyId();

        $project =Project::create($data);

        if (!empty($data['user_ids'])) {
            $project
                ->users()
                ->sync($data['user_ids']);
        }

        return $project
            ->load([
                'manager',
                'users'
            ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Update Project
    |--------------------------------------------------------------------------
    */
    public function update($id, array $data) {
        $project = Project::query()
            ->where('company_id', $this->getCompanyId())
            ->findOrFail($id);

        // Update project details
        $project->update($data);

        if (isset($data['user_ids'])) {
            $project->users()->sync($data['user_ids']);
        }

        return $project
            ->fresh([
                'manager',
                'users'
            ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Archive Project
    |--------------------------------------------------------------------------
    */
    public function archive(int $id) {
        $project = Project::query()
            ->where('company_id', $this->getCompanyId())
            ->findOrFail($id);

        return $project->update(['status' => 'archived' ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Project
    |--------------------------------------------------------------------------
    */

    public function delete($id) {
        $project = Project::query()
            ->where('company_id', $this->getCompanyId())
            ->findOrFail($id);

        return $project->delete();
    }
}
