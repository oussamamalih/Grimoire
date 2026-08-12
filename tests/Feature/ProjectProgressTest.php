<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectProgressTest extends TestCase
{
    use RefreshDatabase;

    private User $responsable;
    private User $chercheur;
    private User $assistant;
    private Project $project;

    protected function setUp(): void
    {
        parent::setUp();

        $this->responsable = User::factory()->create(['name' => 'Responsable']);
        $this->chercheur = User::factory()->create(['name' => 'Chercheur']);
        $this->assistant = User::factory()->create(['name' => 'Assistant']);

        $this->project = Project::factory()->create([
            'title' => 'Projet Recherche Initial',
            'description' => 'Description initiale',
            'avancement' => 10,
        ]);

        $this->project->users()->attach([
            $this->responsable->id => ['role' => 'responsable'],
            $this->chercheur->id => ['role' => 'chercheur'],
            $this->assistant->id => ['role' => 'etudiant_assistant'],
        ]);
    }

    public function test_chercheur_can_update_project_progress(): void
    {
        $response = $this->actingAs($this->chercheur)
            ->patch(route('projects.update-progress', $this->project), [
                'avancement' => 50,
            ]);

        $response->assertRedirect(route('projects.show', $this->project));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('projects', [
            'id' => $this->project->id,
            'avancement' => 50,
        ]);
    }

    public function test_chercheur_cannot_update_general_project_info(): void
    {
        $response = $this->actingAs($this->chercheur)
            ->put(route('projects.update', $this->project), [
                'title' => 'Titre Modifié Illégalement',
                'description' => 'Nouvelle description',
                'status' => 'encours',
                'avancement' => 80,
            ]);

        $response->assertStatus(403);
    }

    public function test_etudiant_assistant_cannot_update_progress(): void
    {
        $response = $this->actingAs($this->assistant)
            ->patch(route('projects.update-progress', $this->project), [
                'avancement' => 75,
            ]);

        $response->assertStatus(403);
    }

    public function test_cannot_remove_last_responsable(): void
    {
        $response = $this->actingAs($this->responsable)
            ->delete(route('projects.members.destroy', [$this->project, $this->responsable]));

        $response->assertRedirect(route('projects.show', $this->project));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('project_user', [
            'project_id' => $this->project->id,
            'user_id' => $this->responsable->id,
            'role' => 'responsable',
        ]);
    }

    public function test_cannot_change_role_of_last_responsable(): void
    {
        $response = $this->actingAs($this->responsable)
            ->put(route('projects.members.update', [$this->project, $this->responsable]), [
                'role' => 'chercheur',
            ]);

        $response->assertRedirect(route('projects.show', $this->project));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('project_user', [
            'project_id' => $this->project->id,
            'user_id' => $this->responsable->id,
            'role' => 'responsable',
        ]);
    }
}
