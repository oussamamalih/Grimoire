<?php

namespace App\Listeners;

use App\Events\MemberAddedToProject;
use App\Notifications\ProjectMemberAddedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendProjectMemberNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(MemberAddedToProject $event): void
    {
        $event->user->notify(new ProjectMemberAddedNotification($event->project, $event->role));
    }
}
