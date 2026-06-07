<?php

namespace App\Observers;

use App\Models\Task;
use App\Services\AuditLogService;

class TaskObserver
{
    /**
     * Handle the Task "created" event.
     */
    public function created(Task $task): void
    {
        AuditLogService::log(
            'created',
            'task',
            $task->id,
            null,
            $task->toArray()
        );
    }

    /**
     * Handle the Task "updated" event.
     */
    public function updated(Task $task): void
    {
        AuditLogService::log(
            'updated',
            'task',
            $task->id,
            $task->getOriginal(),
            $task->toArray()
        );
    }

    /**
     * Handle the Task "deleted" event.
     */
    public function deleted(Task $task): void
    {
        AuditLogService::log(
            'deleted',
            'task',
            $task->id,
            $task->toArray(),
            null
        );
    }

    /**
     * Handle the Task "restored" event.
     */
    public function restored(Task $task): void
    {
        AuditLogService::log(
            'restored',
            'task',
            $task->id,
            null,
            $task->toArray()
        );
    }

    /**
     * Handle the Task "force deleted" event.
     */
    public function forceDeleted(Task $task): void
    {
        AuditLogService::log(
            'force_deleted',
            'task',
            $task->id,
            $task->toArray(),
            null
        );
    }
}
