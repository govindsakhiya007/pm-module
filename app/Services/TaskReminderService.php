<?php

namespace App\Services;

use App\Notifications\TaskDeadlineNotification;
use App\Models\Task;

class TaskReminderService
{
    /// Send reminders for tasks approaching their deadlines
    public function send()
    {
        $this->sendReminder(48, '48h');
        $this->sendReminder(24, '24h');
        $this->sendReminder(12, '12h');
        $this->sendReminder(1, '1h');
        $this->sendOverdue();
    }

    // Helper method to send reminders based on hours before deadline
    private function sendReminder(
        int $hours,
        string $type
    )
    {
        $start = now()
            ->addHours($hours)
            ->startOfHour();

        $end = now()
            ->addHours($hours)
            ->endOfHour();

        //  Fetch tasks with deadlines between $start and $end, excluding completed tasks
        Task::with([
            'employee',
            'project'
        ])
        ->whereBetween('deadline', [$start, $end])
        ->whereNotIn('status', ['completed'])
        ->chunk(100, function ($tasks) use ($type) {
                foreach ($tasks as $task) {
                    // Employee
                    $task->employee?->notify(new TaskDeadlineNotification($task, $type));

                    // Project Manager
                    $task->project?->manager?->notify(new TaskDeadlineNotification($task, $type));
                }
            }
        );
    }

    // Helper method to send notifications for overdue tasks
    private function sendOverdue()
    {
        Task::with([
            'employee',
            'project'
        ])
        ->where('deadline', '<', now())
        ->whereNotIn('status', ['completed'])
        ->chunk(100, function ($tasks) {
                foreach ($tasks as $task) {
                    $task->employee?->notify(new TaskDeadlineNotification($task, 'overdue'));
                    $task->project?->manager?->notify(new TaskDeadlineNotification($task, 'overdue'));
                }
            }
        );
    }
}