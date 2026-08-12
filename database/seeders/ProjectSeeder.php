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
        $chercheur1 = User::where('email', 'chercheur@example.com')->first();
        $assistant1 = User::where('email', 'assistant@example.com')->first();
        $chercheur2 = User::where('email', 'chercheur2@example.com')->first();
        $assistant2 = User::where('email', 'assistant2@example.com')->first();

        // Project 1: BioAI
        $p1 = Project::create([
            'title' => 'BioAI: Modélisation Prédictive par Deep Learning',
            'description' => 'Développement d’algorihmes d’apprentissage profond pour l’analyse séquentielle de données génomiques et l’identification de marqueurs oncologiques.',
            'status' => 'encours',
            'avancement' => 70,
        ]);
        $p1->users()->attach([
            $responsable->id => ['role' => 'responsable'],
            $chercheur1->id => ['role' => 'chercheur'],
            $assistant1->id => ['role' => 'etudiant_assistant'],
        ]);

        // Project 2: QuantumGrid
        $p2 = Project::create([
            'title' => 'QuantumGrid: Optimisation des Calculs Distribués',
            'description' => 'Recherche sur les architectures de calcul distribué à haute performance pour la simulation de systèmes quantiques complexes.',
            'status' => 'encours',
            'avancement' => 45,
        ]);
        $p2->users()->attach([
            $responsable->id => ['role' => 'responsable'],
            $chercheur2->id => ['role' => 'chercheur'],
            $assistant2->id => ['role' => 'etudiant_assistant'],
        ]);

        // Project 3: EcoSensors
        $p3 = Project::create([
            'title' => 'EcoSensors: Réseau IoT d’Analyse Environnementale',
            'description' => 'Déploiement de micro-capteurs autonomes pour la mesure en temps réel de la qualité de l’air et la modélisation micro-climatique urbaine.',
            'status' => 'encours',
            'avancement' => 85,
        ]);
        $p3->users()->attach([
            $chercheur1->id => ['role' => 'responsable'],
            $responsable->id => ['role' => 'chercheur'],
            $assistant1->id => ['role' => 'etudiant_assistant'],
        ]);

        // Project 4: NeuroMap (Archived)
        $p4 = Project::create([
            'title' => 'NeuroMap: Cartographie Fonctionnelle du Cortex',
            'description' => 'Analyse des signaux EEG et IRMf pour la reconstitution de cartographies cognitives dynamiques.',
            'status' => 'cloture',
            'avancement' => 100,
        ]);
        $p4->users()->attach([
            $responsable->id => ['role' => 'responsable'],
            $chercheur2->id => ['role' => 'chercheur'],
        ]);
        $p4->delete(); // Soft delete for archiving
    }
}
