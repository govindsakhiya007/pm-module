<?php

namespace App\Services;

use App\Models\Task;
use App\Models\WorkLog;
use App\Models\WorkLogReply;
use Illuminate\Support\Facades\Auth;

class WorkLogService
{
    // Create a new work log entry
    public function create(array $data)
    {
        $user = Auth::user();

        $task = Task::findOrFail($data['task_id']);

        // Employee validation
        if (
            $task->assigned_to !== $user->id
        ) {
            abort(403,'Unauthorized');
        }

        // Handle file upload if exists
        if (
            request()->hasFile('attachment')
        ) {
            $data['attachment'] = request()
                ->file('attachment')
                ->store(
                    'work-logs',
                    'public'
                );
        }

        // Create the work log entry
        return WorkLog::create([
            'task_id' => $task->id,
            'employee_id' => $user->id,
            'description' => $data['description'],
            'hours_worked' => $data['hours_worked'],
            'attachment' => $data['attachment'] ?? null
        ]);
    }

    // Reply to a work log entry
    public function reply(int $id, array $data)
    {
        $user = Auth::user();
        $workLog = WorkLog::with(
            'task.project'
        )->findOrFail($id);

        // Manager validation
        if (
            $workLog->task->project->project_manager_id !== $user->id
        ) {
            abort(403, 'Unauthorized');
        }

        // Log the manager's reply in the audit log
        AuditLogService::log(
            'manager_reply',
            'work_log',
            $workLog->id,
            null,
            [
                'message' => $data['message']
            ]
        );

        // Create the reply
        return WorkLogReply::create([
            'work_log_id' => $workLog->id,
            'manager_id' => $user->id,
            'message' => $data['message']
        ]);
    }
}