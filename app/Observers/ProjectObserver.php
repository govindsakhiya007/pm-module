<?php

namespace App\Observers;

use App\Models\Project;
use App\Services\AuditLogService;

class ProjectObserver
{
    /**
     * Handle the Project "created" event.
     */
    public function created(Project $project): void
    {
        AuditLogService::log(
            'created',
            'project',
            $project->id,
            null,
            $project->toArray()
        );
    }

    /**
     * Handle the Project "updated" event.
     */
    public function updated(Project $project): void
    {
        AuditLogService::log(
            'updated',
            'project',
            $project->id,
            $project->getOriginal(),
            $project->toArray()
        );
    }

    /**
     * Handle the Project "deleted" event.
     */
    public function deleted(Project $project): void
    {
        AuditLogService::log(
            'deleted',
            'project',
            $project->id,
            $project->toArray(),
            null
        );
    }

    /**
     * Handle the Project "restored" event.
     */
    public function restored(Project $project): void
    {
        AuditLogService::log(
            'restored',
            'project',
            $project->id,
            null,
            $project->toArray()
        );
    }

    /**
     * Handle the Project "force deleted" event.
     */
    public function forceDeleted(Project $project): void
    {
        AuditLogService::log(
            'force_deleted',
            'project',
            $project->id,
            $project->toArray(),
            null
        );
    }
}
