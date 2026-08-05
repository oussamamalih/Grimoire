<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectMemberManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $responsable;
    private User $chercheur;
    private User $assistant;
    private User $nonMember;
    private Project $project;

    protected function setUp(): void
    {
        parent::setUp();

        $this->responsable = User::factory()->create(['name' => 'Responsable']);
        $this->chercheur = User::factory()->create(['name' => 'Chercheur']);
        $this->assistant = User::factory()->create(['name' => 'Assistant']);
        $this->nonMember = User::factory()->create(['name' => 'Non Member']);

        $this->project = Project::factory()->create([
            'title' => 'Projet Test',
            'description' => 'Description test',
            'status' => 'encours',
            'avancement' => 20,
        ]);

        // Attach responsable and chercheur
        $this->project->users()->attach([
            $this->responsable->id => ['role' => 'responsable'],
            $this->chercheur->id => ['role' => 'chercheur'],
        ]);
    }

    public function test_responsable_can_view_add_member_form(): void
    {
        $response = $this->actingAs($this->responsable)
            ->get(route('projects.members.create', $this->project));

        $response->assertStatus(200);
        $response->assertSee('Ajouter un membre au projet');
        $response->assertSee($this->nonMember->name);
    }

    public function test_responsable_can_add_member(): void
    {
        $response = $this->actingAs($this->responsable)
            ->post(route('projects.members.store', $this->project), [
                'user_id' => $this->nonMember->id,
                'role' => 'etudiant_assistant',
            ]);

        $response->assertRedirect(route('projects.show', $this->project));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('project_user', [
            'project_id' => $this->project->id,
            'user_id' => $this->nonMember->id,
            'role' => 'etudiant_assistant',
        ]);
    }

    public function test_responsable_can_modify_member_role(): void
    {
        $response = $this->actingAs($this->responsable)
            ->put(route('projects.members.update', [$this->project, $this->chercheur]), [
                'role' => 'responsable',
            ]);

        $response->assertRedirect(route('projects.show', $this->project));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('project_user', [
            'project_id' => $this->project->id,
            'user_id' => $this->chercheur->id,
            'role' => 'responsable',
        ]);
    }

    public function test_responsable_can_remove_member(): void
    {
        $response = $this->actingAs($this->responsable)
            ->delete(route('projects.members.destroy', [$this->project, $this->chercheur]));

        $response->assertRedirect(route('projects.show', $this->project));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('project_user', [
            'project_id' => $this->project->id,
            'user_id' => $this->chercheur->id,
        ]);
    }

    public function test_chercheur_cannot_manage_members(): void
    {
        // View create form
        $response = $this->actingAs($this->chercheur)
            ->get(route('projects.members.create', $this->project));
        $response->assertStatus(403);

        // Add member
        $response = $this->actingAs($this->chercheur)
            ->post(route('projects.members.store', $this->project), [
                'user_id' => $this->nonMember->id,
                'role' => 'etudiant_assistant',
            ]);
        $response->assertStatus(403);

        // Modify role
        $response = $this->actingAs($this->chercheur)
            ->put(route('projects.members.update', [$this->project, $this->responsable]), [
                'role' => 'chercheur',
            ]);
        $response->assertStatus(403);

        // Remove member
        $response = $this->actingAs($this->chercheur)
            ->delete(route('projects.members.destroy', [$this->project, $this->responsable]));
        $response->assertStatus(403);
    }

    public function test_etudiant_assistant_cannot_manage_members(): void
    {
        // Attach assistant first
        $this->project->users()->attach($this->assistant->id, ['role' => 'etudiant_assistant']);

        // View create form
        $response = $this->actingAs($this->assistant)
            ->get(route('projects.members.create', $this->project));
        $response->assertStatus(403);

        // Add member
        $response = $this->actingAs($this->assistant)
            ->post(route('projects.members.store', $this->project), [
                'user_id' => $this->nonMember->id,
                'role' => 'chercheur',
            ]);
        $response->assertStatus(403);
    }

    public function test_cannot_add_already_existing_member(): void
    {
        $response = $this->actingAs($this->responsable)
            ->post(route('projects.members.store', $this->project), [
                'user_id' => $this->chercheur->id,
                'role' => 'chercheur',
            ]);

        $response->assertSessionHasErrors(['user_id']);
    }

    public function test_cannot_assign_invalid_role(): void
    {
        $response = $this->actingAs($this->responsable)
            ->post(route('projects.members.store', $this->project), [
                'user_id' => $this->nonMember->id,
                'role' => 'admin_superieur',
            ]);

        $response->assertSessionHasErrors(['role']);
    }

    public function test_user_cannot_manage_members_of_other_project(): void
    {
        $otherProject = Project::factory()->create();

        $response = $this->actingAs($this->responsable)
            ->post(route('projects.members.store', $otherProject), [
                'user_id' => $this->nonMember->id,
                'role' => 'chercheur',
            ]);

        $response->assertStatus(403);
    }
}
