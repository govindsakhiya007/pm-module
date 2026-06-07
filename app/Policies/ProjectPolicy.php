<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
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
    public function view(User $user, Project $project): bool
    {
        // Admin full access
        if ($user->role === 'admin') {
            return true;
        }

        // Manager only assigned project
        if ($user->role === 'project_manager') {
            return $project->project_manager_id === $user->id;
        }

        // Employee only project assigned
        if ($user->role === 'employee') {
            return $project->users()
                ->where(
                    'user_id',
                    $user->id
                )
                ->exists();
        }

        return false;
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
    public function update(User $user, Project $project): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        return $project->project_manager_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Project $project): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Project $project): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Project $project): bool
    {
        return false;
    }
}
