<?php

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProjectClosureReportNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Project $project,
        public string $report,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Rapport de clôture du projet')
            ->line(sprintf('Le projet "%s" a été clôturé.', $this->project->title))
            ->line('Voici le rapport de synthèse :')
            ->line($this->report)
            ->action('Voir le projet', route('projects.show', $this->project));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'project_id' => $this->project->id,
            'project_title' => $this->project->title,
            'report' => $this->report,
            'message' => sprintf('Le projet "%s" a été clôturé. Voici le rapport de synthèse.', $this->project->title),
        ];
    }
}
