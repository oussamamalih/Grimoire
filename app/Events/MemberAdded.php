<?php

namespace App\Events;

use App\Models\Project;
use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MemberAdded
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public User $user;
    public Project $project;
    public string $role;

    /**
     * Create a new event instance.
     */
    public function __construct(User $user, Project $project, string $role)
    {
        $this->user = $user;
        $this->project = $project;
        $this->role = $role;
    }
}
