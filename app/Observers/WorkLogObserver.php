<?php

namespace App\Observers;

use App\Models\WorkLog;
use App\Services\AuditLogService;

class WorkLogObserver
{
    /**
     * Handle the WorkLog "created" event.
     */
    public function created(WorkLog $workLog): void
    {
        AuditLogService::log(
            'submitted',
            'work_log',
            $workLog->id,
            null,
            $workLog->toArray()
        );
    }

    /**
     * Handle the WorkLog "updated" event.
     */
    public function updated(WorkLog $workLog): void
    {
        AuditLogService::log(
            'updated',
            'work_log',
            $workLog->id,
            $workLog->getOriginal(),
            $workLog->toArray()
        );
    }

    /**
     * Handle the WorkLog "deleted" event.
     */
    public function deleted(WorkLog $workLog): void
    {
        AuditLogService::log(
            'deleted',
            'work_log',
            $workLog->id,
            $workLog->toArray(),
            null
        );
    }

    /**
     * Handle the WorkLog "restored" event.
     */
    public function restored(WorkLog $workLog): void
    {
        AuditLogService::log(
            'restored',
            'work_log',
            $workLog->id,
            null,
            $workLog->toArray()
        );
    }

    /**
     * Handle the WorkLog "force deleted" event.
     */
    public function forceDeleted(WorkLog $workLog): void
    {
        AuditLogService::log(
            'force_deleted',
            'work_log',
            $workLog->id,
            $workLog->toArray(),
            null
        );
    }
}
