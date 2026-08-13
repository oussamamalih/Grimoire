<?php

namespace Tests\Feature;

use App\Events\MemberAdded;
use App\Models\Project;
use App\Models\User;
use App\Notifications\MemberAddedNotification;
use App\Listeners\SendMemberNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class MemberAddedEventTest extends TestCase
{
    use RefreshDatabase;

    private User $responsable;
    private User $newMember;
    private Project $project;

    protected function setUp(): void
    {
        parent::setUp();

        $this->responsable = User::factory()->create();
        $this->newMember = User::factory()->create();
        $this->project = Project::factory()->create();

        // Attach responsable
        $this->project->users()->attach($this->responsable->id, ['role' => 'responsable']);
    }

    public function test_adding_member_dispatches_member_added_event(): void
    {
        Event::fake([MemberAdded::class]);

        $response = $this->actingAs($this->responsable)
            ->post(route('projects.members.store', $this->project), [
                'user_id' => $this->newMember->id,
                'role' => 'chercheur',
            ]);

        $response->assertRedirect(route('projects.show', $this->project));

        Event::assertDispatched(MemberAdded::class, function ($event) {
            return $event->user->id === $this->newMember->id
                && $event->project->id === $this->project->id
                && $event->role === 'chercheur';
        });
    }

    public function test_send_member_notification_listener_is_queued(): void
    {
        Queue::fake();

        // Dispatch the event manually to see if the listener is queued
        event(new MemberAdded($this->newMember, $this->project, 'chercheur'));

        Queue::assertPushed(\Illuminate\Events\CallQueuedListener::class, function ($job) {
            return $job->class === SendMemberNotification::class;
        });
    }

    public function test_listener_sends_notification_to_user(): void
    {
        Notification::fake();

        $event = new MemberAdded($this->newMember, $this->project, 'chercheur');
        $listener = new SendMemberNotification();
        $listener->handle($event);

        Notification::assertSentTo(
            $this->newMember,
            MemberAddedNotification::class,
            function ($notification) {
                return $notification->project->id === $this->project->id
                    && $notification->role === 'chercheur';
            }
        );
    }

    public function test_notification_stores_correct_data_in_database(): void
    {
        $this->newMember->notify(new MemberAddedNotification($this->project, 'chercheur'));

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $this->newMember->id,
            'notifiable_type' => User::class,
        ]);

        $notification = $this->newMember->notifications()->first();
        $this->assertNotNull($notification);
        $this->assertEquals($this->project->id, $notification->data['project_id']);
        $this->assertEquals($this->project->title, $notification->data['project_title']);
        $this->assertEquals('chercheur', $notification->data['role']);
    }
}
