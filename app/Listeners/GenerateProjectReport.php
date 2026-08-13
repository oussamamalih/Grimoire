<?php

namespace App\Listeners;

use App\Events\ProjectClosed;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Storage;
//create by Teresa

class GenerateProjectReport implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ProjectClosed $event): void
    {
        $project = $event->project;
        $project->load('users');

        $timestamp = now()->format('Ymd_His');
        $fileName = "reports/rapport_projet_{$project->id}_{$timestamp}.txt";

        $content = "=========================================\n";
        $content .= "RAPPORT DE SYNTHÈSE - PROJET CLÔTURÉ\n";
        $content .= "=========================================\n";
        $content .= "ID Projet       : " . $project->id . "\n";
        $content .= "Titre           : " . $project->title . "\n";
        $content .= "Description     : " . ($project->description ?? 'Aucune description') . "\n";
        $content .= "Statut          : " . $project->status . "\n";
        $content .= "Avancement      : " . $project->avancement . "%\n";
        $content .= "Généré le       : " . now()->toDateTimeString() . "\n\n";

        $content .= "Membres du projet :\n";
        $content .= "-------------------\n";
        foreach ($project->users as $user) {
            $roleFormatted = str_replace('_', ' ', $user->pivot->role);
            $content .= "- " . $user->name . " (" . $user->email . ") - Rôle: " . ucfirst($roleFormatted) . "\n";
        }
        $content .= "=========================================\n";

        Storage::disk('local')->put($fileName, $content);
    }
}
