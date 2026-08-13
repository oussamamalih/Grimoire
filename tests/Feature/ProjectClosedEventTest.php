<?php

namespace Tests\Feature;

use App\Events\ProjectClosed;
use App\Models\Project;
use App\Models\User;
use App\Listeners\GenerateProjectReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectClosedEventTest extends TestCase
{
    use RefreshDatabase;

    private User $responsable;
    private Project $project;

    protected function setUp(): void
    {
        parent::setUp();

        $this->responsable = User::factory()->create();
        $this->project = Project::factory()->create([
            'status' => 'encours',
            'title' => 'Mon Projet de Recherche',
            'description' => 'Description détaillée du projet',
            'avancement' => 50,
        ]);

        // Attach responsable
        $this->project->users()->attach($this->responsable->id, ['role' => 'responsable']);
    }

    public function test_closing_project_dispatches_project_closed_event(): void
    {
        Event::fake([ProjectClosed::class]);

        $response = $this->actingAs($this->responsable)
            ->put(route('projects.update', $this->project), [
                'title' => 'Mon Projet de Recherche Modifié',
                'description' => 'Description détaillée du projet',
                'status' => 'cloture',
                'avancement' => 100,
            ]);

        $response->assertRedirect(route('projects.show', $this->project));

        Event::assertDispatched(ProjectClosed::class, function ($event) {
            return $event->project->id === $this->project->id;
        });
    }

    public function test_project_closed_event_does_not_dispatch_if_status_does_not_transition_to_cloture(): void
    {
        Event::fake([ProjectClosed::class]);

        $response = $this->actingAs($this->responsable)
            ->put(route('projects.update', $this->project), [
                'title' => 'Mon Projet de Recherche Modifié',
                'description' => 'Description détaillée du projet',
                'status' => 'encours',
                'avancement' => 60,
            ]);

        $response->assertRedirect(route('projects.show', $this->project));

        Event::assertNotDispatched(ProjectClosed::class);
    }

    public function test_generate_project_report_listener_is_queued(): void
    {
        Queue::fake();

        event(new ProjectClosed($this->project));

        Queue::assertPushed(\Illuminate\Events\CallQueuedListener::class, function ($job) {
            return $job->class === GenerateProjectReport::class;
        });
    }

    public function test_listener_generates_report_file_in_storage(): void
    {
        Storage::fake('local');

        $this->project->status = 'cloture';
        $this->project->save();

        $event = new ProjectClosed($this->project);
        $listener = new GenerateProjectReport();
        $listener->handle($event);

        // Find the generated file in local storage under the 'reports' directory
        $files = Storage::disk('local')->allFiles('reports');
        $this->assertCount(1, $files);

        $reportPath = $files[0];
        $this->assertStringStartsWith('reports/rapport_projet_' . $this->project->id . '_', $reportPath);

        $reportContent = Storage::disk('local')->get($reportPath);

        // Assert report contains correct project data
        $this->assertStringContainsString('RAPPORT DE SYNTHÈSE - PROJET CLÔTURÉ', $reportContent);
        $this->assertStringContainsString('ID Projet       : ' . $this->project->id, $reportContent);
        $this->assertStringContainsString('Titre           : ' . $this->project->title, $reportContent);
        $this->assertStringContainsString('Description     : ' . $this->project->description, $reportContent);
        $this->assertStringContainsString('Statut          : cloture', $reportContent);
        $this->assertStringContainsString('Avancement      : 50%', $reportContent);
        $this->assertStringContainsString('- ' . $this->responsable->name, $reportContent);
        $this->assertStringContainsString('Rôle: Responsable', $reportContent);
    }
}
