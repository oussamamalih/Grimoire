<?php

namespace App\Listeners;

use App\Events\ProjectClosed;
use App\Notifications\ProjectClosureReportNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class GenerateProjectClosureReport implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(ProjectClosed $event): void
    {
        $project = $event->project->load('users');
        $summary = [
            'Projet' => $project->title,
            'Statut' => $project->status,
            'Progression' => $project->avancement.'%',
            'Membres' => $project->users->map(fn ($member) => sprintf('%s (%s)', $member->name, $member->pivot->role))->implode(', '),
        ];

        $report = implode("\n", array_map(
            fn ($label, $value) => sprintf('%s : %s', $label, $value),
            array_keys($summary),
            $summary,
        ));

        foreach ($project->users as $member) {
            $member->notify(new ProjectClosureReportNotification($project, $report));
        }
    }
}
