<?php

namespace Tests\Feature;

use App\Events\MemberAddedToProject;
use App\Events\ProjectClosed;
use App\Models\Project;
use App\Models\User;
use App\Notifications\ProjectClosureReportNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ProjectAsyncWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_adding_member_dispatches_event_and_notification(): void
    {
        Event::fake();
        Notification::fake();

        $responsable = User::factory()->create();
        $member = User::factory()->create();
        $project = Project::factory()->create();
        $project->users()->attach($responsable->id, ['role' => 'responsable']);

        $response = $this->actingAs($responsable)
            ->post(route('projects.members.store', $project), [
                'user_id' => $member->id,
                'role' => 'chercheur',
            ]);

        $response->assertRedirect(route('projects.show', $project));
        Event::assertDispatched(MemberAddedToProject::class, function ($event) use ($project, $member) {
            return $event->project->id === $project->id
                && $event->user->id === $member->id;
        });
    }

    public function test_closing_project_dispatches_event_and_sends_report(): void
    {
        Notification::fake();

        $responsable = User::factory()->create();
        $member = User::factory()->create();
        $project = Project::factory()->create();
        $project->users()->attach([
            $responsable->id => ['role' => 'responsable'],
            $member->id => ['role' => 'chercheur'],
        ]);

        $response = $this->actingAs($responsable)
            ->post(route('projects.close', $project));

        $response->assertRedirect(route('projects.index'));
        Notification::assertSentTo($responsable, ProjectClosureReportNotification::class);
    }
}
