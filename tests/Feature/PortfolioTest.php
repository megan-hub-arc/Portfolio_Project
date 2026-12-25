<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_public_portfolio_is_visible_to_guests(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Portfolio'));
    }

    public function test_the_portfolio_lists_the_latest_saved_projects_first(): void
    {
        $older = Project::factory()->create(['title' => 'Older project', 'created_at' => now()->subDay()]);
        $newer = Project::factory()->create(['title' => 'Newer project', 'created_at' => now()]);

        $this->get(route('home'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Portfolio')
                ->has('projects', 2)
                ->where('projects.0.id', $newer->id)
                ->where('projects.1.id', $older->id));
    }
}
