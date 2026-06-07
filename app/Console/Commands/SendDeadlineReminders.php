<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Services\TaskReminderService;

class SendDeadlineReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tasks:deadline-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send task reminders';

    /**
     * Execute the console command.
     */
    public function handle(TaskReminderService $reminderService)
    {
        $reminderService->send();

        $this->info('Task reminders sent.');
    }
}
