<?php

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class MemberAddedNotification extends Notification
{
    use Queueable;

    public Project $project;
    public string $role;

    /**
     * Create a new notification instance.
     */
    public function __construct(Project $project, string $role)
    {
        $this->project = $project;
        $this->role = $role;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'project_id' => $this->project->id,
            'project_title' => $this->project->title,
            'role' => $this->role,
            'message' => "Vous avez été ajouté au projet \"{$this->project->title}\" en tant que " . str_replace('_', ' ', $this->role) . ".",
        ];
    }
}
