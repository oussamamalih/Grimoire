<?php

namespace App\Http\Controllers;

use App\Events\ProjectClosed;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $projects = auth()->user()->projects()->with('users')->get();

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(StoreProjectRequest $request)
    {
        $project = Project::create($request->validated());

        $project->users()->attach(auth()->id(), [
            'role' => 'responsable',
        ]);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Projet créé avec succès.');
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);

        $project->load('users');

        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $this->authorize('update', $project);

        return view('projects.edit', compact('project'));
    }

    public function update(UpdateProjectRequest $request, Project $project)
    {
        $this->authorize('update', $project);

        $oldStatus = $project->status;
        $project->update($request->validated());

        if ($oldStatus !== 'cloture' && $project->status === 'cloture') {
            ProjectClosed::dispatch($project);
        }

        return redirect()->route('projects.show', $project)
            ->with('success', 'Projet mis à jour avec succès.');
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        $project->update(['status' => 'cloture']);
        event(new ProjectClosed($project));
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Projet archivé avec succès.');
    }

    public function close(Project $project)
    {
        $this->authorize('close', $project);

        $project->update(['status' => 'cloture']);
        event(new ProjectClosed($project));
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Projet clôturé avec succès.');
    }

    public function updateProgress(Request $request, Project $project)
    {
        $this->authorize('updateProgress', $project);

        $validated = $request->validate([
            'avancement' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $project->update([
            'avancement' => $validated['avancement'],
        ]);

        return redirect()->route('projects.show', $project)
            ->with('success', "L'avancement du projet a été mis à jour à {$validated['avancement']}%.");
    }

    public function archived()
    {
        $projects = Project::onlyTrashed()
            ->whereHas('users', fn ($q) => $q->where('user_id', auth()->id()))
            ->with('users')
            ->get();

        return view('projects.archived', compact('projects'));
    }
}
