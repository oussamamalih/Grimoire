<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    $projects = $user->projects()->with('users')->get();

    $responsableCount = $projects->filter(fn ($p) => $p->pivot->role === 'responsable')->count();
    $chercheurCount = $projects->filter(fn ($p) => $p->pivot->role === 'chercheur')->count();
    $assistantCount = $projects->filter(fn ($p) => $p->pivot->role === 'etudiant_assistant')->count();
    $avgProgress = $projects->count() > 0 ? round($projects->avg('avancement')) : 0;

    return view('dashboard', compact('projects', 'responsableCount', 'chercheurCount', 'assistantCount', 'avgProgress'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('projects/archived', [ProjectController::class, 'archived'])->name('projects.archived');
    Route::post('projects/{project}/close', [ProjectController::class, 'close'])->name('projects.close');
    Route::patch('projects/{project}/progress', [ProjectController::class, 'updateProgress'])->name('projects.update-progress');
    Route::resource('projects', ProjectController::class);

    Route::get('projects/{project}/members/create', [ProjectUserController::class, 'create'])->name('projects.members.create');
    Route::post('projects/{project}/members', [ProjectUserController::class, 'store'])->name('projects.members.store');
    Route::put('projects/{project}/members/{user}', [ProjectUserController::class, 'update'])->name('projects.members.update');
    Route::delete('projects/{project}/members/{user}', [ProjectUserController::class, 'destroy'])->name('projects.members.destroy');
});

require __DIR__.'/auth.php';
