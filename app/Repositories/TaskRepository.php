<?php

namespace App\Repositories;

use App\Models\Task;
use App\Repositories\Interfaces\TaskRepositoryInterface;

class TaskRepository implements TaskRepositoryInterface
{
    private function getCompanyId()
    {
        return auth()->user()->company_id;
    }

    /*
    |--------------------------------------------------------------------------
    | Get All Tasks
    |--------------------------------------------------------------------------
    */
    public function getAll($filters = [])
    {
        $query = Task::query()
            ->where(
                'company_id', $this->getCompanyId()
            )
            ->with([
                'project:id,project_name',
                'assignee:id,name,email',
                'creator:id,name'
            ]);

        /*
        |--------------------------------------------------------------------------
        | RBAC
        |--------------------------------------------------------------------------
        */
        $user = auth()->user();

        // Project Manager
        if ($user->role === 'project_manager') {
            $query->whereHas('project',
                fn($q)=> $q->where('project_manager_id', $user->id)
            );
        }

        // Employee
        if ($user->role ==='employee') {
            $query->where('assigned_to', $user->id);
        }

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */
        if (!empty($filters['search'])) {
            $query->where('task_name','like','%' .$filters['search']. '%');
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
        | Priority Filter
        |--------------------------------------------------------------------------
        */
        if (!empty($filters['priority'])) {
            $query->where('priority',$filters['priority']);
        }

        /*
        |--------------------------------------------------------------------------
        | Employee Filter
        |--------------------------------------------------------------------------
        */
        if (!empty($filters['employee_id'])) {
            $query->where('assigned_to',$filters['employee_id']);
        }

        /*
        |--------------------------------------------------------------------------
        | Project Filter
        |--------------------------------------------------------------------------
        */

        if (!empty($filters['project_id'])) {
            $query->where('project_id', $filters['project_id']);
        }

        /*
        |--------------------------------------------------------------------------
        | Deadline Range
        |--------------------------------------------------------------------------
        */

        if (!empty($filters['deadline_from'])) {
            $query->whereDate('deadline','>=',$filters['deadline_from']);
        }

        if (!empty($filters['deadline_to'])) {
            $query->whereDate('deadline','<=',$filters['deadline_to']);
        }

        return $query
            ->latest()
            ->paginate($filters['per_page'] ?? 10);
    }

    /*
    |--------------------------------------------------------------------------
    | Get Single Task
    |--------------------------------------------------------------------------
    */

    public function findById($id)
    {
        return Task::query()
            ->where('company_id',$this->getCompanyId())
            ->with([
                'project',
                'assignee',
                'creator',
                'workLogs.replies'
            ])
            ->findOrFail($id);
    }

    /*
    |--------------------------------------------------------------------------
    | Create Task
    |--------------------------------------------------------------------------
    */
    public function create(array $data)
    {
        $data['company_id'] = $this->getCompanyId();
        $data['created_by'] = auth()->id();

        return Task::create($data)->load([
            'project',
            'assignee',
            'creator'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Update Task
    |--------------------------------------------------------------------------
    */

    public function update($id,array $data)
    {
        $task = Task::query()
            ->where('company_id',$this->getCompanyId())
            ->findOrFail($id);

        $task->update($data);

        return $task->fresh([
            'project',
            'assignee',
            'creator'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Change Status
    |--------------------------------------------------------------------------
    */
    public function updateStatus(
        int $id,
        string $status
    )
    {
        $task = Task::query()
            ->where('company_id',$this->getCompanyId())
            ->findOrFail($id);

        $task->update(['status' => $status]);

        return $task;
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Task
    |--------------------------------------------------------------------------
    */
    public function delete($id)
    {
        $task = Task::query()
            ->where('company_id', $this->getCompanyId())
            ->findOrFail($id);

        return $task->delete();
    }
}