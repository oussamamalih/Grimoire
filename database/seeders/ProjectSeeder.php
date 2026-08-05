<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $responsable = User::where('email', 'responsable@example.com')->first();
        $chercheur = User::where('email', 'chercheur@example.com')->first();
        $assistant = User::where('email', 'assistant@example.com')->first();

        $projects = Project::factory(2)->create();

        foreach ($projects as $index => $project) {
            $project->users()->attach([
                $responsable->id => ['role' => 'responsable'],
                $chercheur->id => ['role' => 'chercheur'],
            ]);

            if ($index === 0) {
                $project->users()->attach($assistant->id, ['role' => 'etudiant_assistant']);
            }
        }
    }
}
