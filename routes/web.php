<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $projects = auth()->user()->projects()->with('users')->get();
    return view('dashboard', compact('projects'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('projects/archived', [ProjectController::class, 'archived'])->name('projects.archived');
    Route::resource('projects', ProjectController::class);

    Route::get('projects/{project}/members/create', [ProjectUserController::class, 'create'])->name('projects.members.create');
    Route::post('projects/{project}/members', [ProjectUserController::class, 'store'])->name('projects.members.store');
    Route::put('projects/{project}/members/{user}', [ProjectUserController::class, 'update'])->name('projects.members.update');
    Route::delete('projects/{project}/members/{user}', [ProjectUserController::class, 'destroy'])->name('projects.members.destroy');
});

require __DIR__.'/auth.php';
