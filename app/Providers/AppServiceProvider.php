<?php

namespace App\Providers;

use App\Events\MemberAddedToProject;
use App\Events\ProjectClosed;
use App\Listeners\GenerateProjectClosureReport;
use App\Listeners\SendProjectMemberNotification;
use App\Models\Project;
use App\Policies\ProjectPolicy;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Project::class, ProjectPolicy::class);

        Event::listen(MemberAddedToProject::class, SendProjectMemberNotification::class);
        Event::listen(ProjectClosed::class, GenerateProjectClosureReport::class);
    }
}
