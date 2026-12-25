<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardOverviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_owner_dashboard_lists_every_project_newest_first(): void
    {
        $older = Project::factory()->create(['title' => 'Older project']);
        $newer = Project::factory()->create(['title' => 'Newer project']);

        $this->actingAs(User::factory()->owner()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard')
                ->where('isOwner', true)
                ->has('projects', 2)
                ->where('projects.0.id', $newer->id)
                ->where('projects.1.id', $older->id)
                ->where('latestProject.id', $newer->id));
    }

    public function test_a_signed_in_non_owner_gets_no_project_data(): void
    {
        Project::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('isOwner', false)
                ->where('projects', null)
                ->where('latestProject', null));
    }
}
