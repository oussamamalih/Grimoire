<?php

namespace App\Http\Controllers;

use App\Events\MemberAddedToProject;
use App\Http\Requests\AddProjectMemberRequest;
use App\Http\Requests\UpdateProjectMemberRequest;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProjectUserController extends Controller
{
    use AuthorizesRequests;

    /**
     * Show form to add a member to the project.
     */
    public function create(Project $project)
    {
        $this->authorize('manageMembers', $project);

        $existingUserIds = $project->users()->pluck('users.id');
        $availableUsers = User::whereNotIn('id', $existingUserIds)->get();

        return view('members.create', compact('project', 'availableUsers'));
    }

    /**
     * Store a new member in the project.
     */
    public function store(AddProjectMemberRequest $request, Project $project)
    {
        $this->authorize('manageMembers', $project);

        $userId = $request->validated('user_id');
        $role = $request->validated('role');

        $project->users()->attach($userId, [
            'role' => $role,
        ]);

        $user = User::findOrFail($userId);
        event(new MemberAddedToProject($project, $user, $role));

        return redirect()->route('projects.show', $project)
            ->with('success', 'Le membre a été ajouté au projet avec succès.');
    }

    /**
     * Update the role of a project member.
     */
    public function update(UpdateProjectMemberRequest $request, Project $project, User $user)
    {
        $this->authorize('manageMembers', $project);

        if (! $project->hasUser($user)) {
            return redirect()->route('projects.show', $project)
                ->with('error', 'Cet utilisateur ne fait pas partie du projet.');
        }

        $role = $request->validated('role');
        $currentRole = $project->getUserRole($user);

        if ($currentRole === 'responsable' && $role !== 'responsable') {
            $responsablesCount = $project->users()->wherePivot('role', 'responsable')->count();
            if ($responsablesCount <= 1) {
                return redirect()->route('projects.show', $project)
                    ->with('error', 'Un projet doit toujours posséder au moins un responsable.');
            }
        }

        $project->users()->sync([
            $user->id => ['role' => $role]
        ], false);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Le rôle du membre a été modifié avec succès.');
    }

    /**
     * Remove a member from the project.
     */
    public function destroy(Project $project, User $user)
    {
        $this->authorize('manageMembers', $project);

        if (! $project->hasUser($user)) {
            return redirect()->route('projects.show', $project)
                ->with('error', 'Cet utilisateur ne fait pas partie du projet.');
        }

        $currentRole = $project->getUserRole($user);

        if ($currentRole === 'responsable') {
            $responsablesCount = $project->users()->wherePivot('role', 'responsable')->count();
            if ($responsablesCount <= 1) {
                return redirect()->route('projects.show', $project)
                    ->with('error', 'Un projet doit toujours posséder au moins un responsable.');
            }
        }

        $project->users()->detach($user->id);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Le membre a été retiré du projet avec succès.');
    }
}
