<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeedersTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeding_creates_projects_and_members(): void
    {
        $this->artisan('db:seed')->assertSuccessful();

        $this->assertDatabaseCount('users', 3);
        $this->assertDatabaseCount('projects', 2);
        $this->assertDatabaseCount('project_user', 5);

        $responsable = User::where('email', 'responsable@example.com')->first();
        $this->assertNotNull($responsable);

        $this->assertTrue(Project::whereHas('users', fn ($query) => $query->where('user_id', $responsable->id)->where('role', 'responsable'))->exists());
    }
}
