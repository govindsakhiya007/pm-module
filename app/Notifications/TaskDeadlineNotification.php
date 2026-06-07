<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskDeadlineNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public $task,
        public string $type
    )
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Task Deadline Notification')
            ->greeting('Hello ' .$notifiable->name)
            ->line($this->message())
            ->line('Task: ' .$this->task->task_name)
            ->line('Deadline: ' .$this->task->deadline->format('Y-m-d H:i'));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'task_name' => $this->task->task_name,
            'message' => $this->message(),
            'deadline' => $this->task->deadline
        ];
    }

    // Helper method to generate message based on type
    private function message()
    {
        return match(
            $this->type
        ) {
            '48h' => 'Task will be due in 48 hours.',
            '24h' => 'Task will be due in 24 hours.',
            '12h' => 'Task will be due in 12 hours.',
            '1h' => 'Task will be due in 1 hour.',
            'overdue' => 'Task is overdue.',
            default => 'Task update.'
        };
    }
}
