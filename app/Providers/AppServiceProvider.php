<?php

namespace App\Providers;

use App\Events\MemberAdded;
use App\Events\ProjectClosed;
use App\Listeners\SendMemberNotification;
use App\Listeners\GenerateProjectReport;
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

        Event::listen(
            MemberAdded::class,
            SendMemberNotification::class
        );

        Event::listen(
            ProjectClosed::class,
            GenerateProjectReport::class
        );
    }
}

