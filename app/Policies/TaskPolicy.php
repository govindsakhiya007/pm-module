<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TaskPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Task $task): bool
    {
        // Admin can view all tasks
        if ($user->role === 'admin') {
            return true;
        }

        // Project Manager can view tasks of their projects
        if ($user->role === 'project_manager') {
            return optional($task->project)->project_manager_id === $user->id;
        }

        // Employee can view only tasks assigned to them
        if ($user->role === 'employee') {
            return $task->assigned_to === $user->id;
        }

        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array(
            $user->role,
            ['admin', 'project_manager']
        );
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Task $task): bool
    {
        // Admin can update all tasks
        if ($user->role === 'admin') {
            return true;
        }

        // Project Manager can update tasks of their projects
        if ($user->role === 'project_manager') {
            return optional($task->project)->project_manager_id === $user->id;
        }

        // Employee only own task
        if ($user->role === 'employee') {
            return $task->assigned_to === $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Task $task): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Task $task): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Task $task): bool
    {
        return false;
    }
}
