<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProjectPolicy
{
    public function view(User $user, Project $project): bool
    {
        return $project->hasUser($user);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Project $project): bool
    {
        return $project->isResponsable($user);
    }

    public function delete(User $user, Project $project): bool
    {
        return $project->isResponsable($user);
    }

    public function close(User $user, Project $project): bool
    {
        return $project->isResponsable($user);
    }

    public function manageMembers(User $user, Project $project): bool
    {
        return $project->isResponsable($user);
    }

    public function updateProgress(User $user, Project $project): bool
    {
        $role = $project->getUserRole($user);

        return in_array($role, ['responsable', 'chercheur']);
    }
}
