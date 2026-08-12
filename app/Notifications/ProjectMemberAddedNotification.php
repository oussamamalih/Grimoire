<?php

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProjectMemberAddedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Project $project,
        public string $role,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Ajout au projet')
            ->line(sprintf('Vous avez été ajouté au projet "%s" avec le rôle "%s".', $this->project->title, $this->role))
            ->action('Voir le projet', route('projects.show', $this->project));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'project_id' => $this->project->id,
            'project_title' => $this->project->title,
            'role' => $this->role,
            'message' => sprintf('Vous avez été ajouté au projet "%s" avec le rôle "%s".', $this->project->title, $this->role),
        ];
    }
}
