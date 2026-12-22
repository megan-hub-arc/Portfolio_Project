<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProjectManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, string|null>  $overrides
     * @return array<string, string|null>
     */
    private function validData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'My New Project',
            'description' => 'A short description of the project.',
            'category' => 'Web Application',
            'project_url' => 'https://example.com/project',
            'technologies' => 'Laravel, Vue',
            'image_url' => '/images/washease.png',
        ], $overrides);
    }

    public function test_guests_cannot_open_or_change_projects(): void
    {
        $project = Project::factory()->create();

        // The page redirects a guest to the starter kit login page.
        $this->get(route('projects.manage'))->assertRedirect(route('login'));

        // The JSON writes answer a guest with 401.
        $this->postJson(route('projects.store'), $this->validData())->assertUnauthorized();
        $this->patchJson(route('projects.update', $project), $this->validData())->assertUnauthorized();
        $this->deleteJson(route('projects.destroy', $project))->assertUnauthorized();

        $this->assertDatabaseCount('projects', 1);
    }

    public function test_signed_in_non_owners_are_denied(): void
    {
        $project = Project::factory()->create(['title' => 'Untouched']);
        $this->actingAs(User::factory()->create());

        $this->get(route('projects.manage'))->assertForbidden();
        $this->postJson(route('projects.store'), $this->validData())->assertForbidden();
        $this->patchJson(route('projects.update', $project), $this->validData())->assertForbidden();
        $this->deleteJson(route('projects.destroy', $project))->assertForbidden();

        $this->assertDatabaseCount('projects', 1);
        $this->assertDatabaseHas('projects', ['id' => $project->id, 'title' => 'Untouched']);
    }

    public function test_the_owner_can_view_the_manage_projects_page(): void
    {
        Project::factory()->count(2)->create();
        $this->actingAs(User::factory()->owner()->create());

        $this->get(route('projects.manage'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Projects/Manage')
                ->has('projects', 2));
    }

    public function test_the_owner_can_add_a_project(): void
    {
        $this->actingAs(User::factory()->owner()->create());

        $this->postJson(route('projects.store'), $this->validData())
            ->assertCreated()
            ->assertJsonPath('title', 'My New Project');

        $this->assertDatabaseHas('projects', ['title' => 'My New Project', 'category' => 'Web Application']);
    }

    public function test_the_owner_can_edit_a_project(): void
    {
        $project = Project::factory()->create(['title' => 'Old title']);
        $this->actingAs(User::factory()->owner()->create());

        $this->patchJson(route('projects.update', $project), $this->validData(['title' => 'Updated title']))
            ->assertOk()
            ->assertJsonPath('id', $project->id)
            ->assertJsonPath('title', 'Updated title');

        $this->assertDatabaseHas('projects', ['id' => $project->id, 'title' => 'Updated title']);
        $this->assertDatabaseMissing('projects', ['title' => 'Old title']);
    }

    public function test_the_owner_can_delete_a_project(): void
    {
        $project = Project::factory()->create();
        $this->actingAs(User::factory()->owner()->create());

        $this->deleteJson(route('projects.destroy', $project))->assertNoContent();

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }

    public function test_a_project_without_a_title_is_rejected_and_not_saved(): void
    {
        $this->actingAs(User::factory()->owner()->create());

        $this->postJson(route('projects.store'), $this->validData(['title' => '']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title' => 'Please enter a project title.']);

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_a_title_of_only_spaces_is_rejected(): void
    {
        $this->actingAs(User::factory()->owner()->create());

        $this->postJson(route('projects.store'), $this->validData(['title' => '   ']))
            ->assertJsonValidationErrors('title');

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_updating_with_an_empty_title_keeps_the_original(): void
    {
        $project = Project::factory()->create(['title' => 'Keep me']);
        $this->actingAs(User::factory()->owner()->create());

        $this->patchJson(route('projects.update', $project), $this->validData(['title' => '']))
            ->assertJsonValidationErrors('title');

        $this->assertDatabaseHas('projects', ['id' => $project->id, 'title' => 'Keep me']);
    }

    public function test_the_project_link_must_be_a_web_url(): void
    {
        $this->actingAs(User::factory()->owner()->create());

        $this->postJson(route('projects.store'), $this->validData(['project_url' => 'javascript:alert(1)']))
            ->assertJsonValidationErrors('project_url');

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_optional_fields_may_be_left_empty(): void
    {
        $this->actingAs(User::factory()->owner()->create());

        $this->postJson(route('projects.store'), $this->validData([
            'project_url' => null,
            'technologies' => null,
            'image_url' => null,
        ]))->assertCreated();

        $this->assertDatabaseHas('projects', ['title' => 'My New Project', 'project_url' => null]);
    }

    public function test_registered_users_are_not_owners(): void
    {
        $this->post('/register', [
            'name' => 'Someone Else',
            'email' => 'someone@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $user = User::where('email', 'someone@example.com')->firstOrFail();

        $this->assertFalse($user->is_owner);
        $this->actingAs($user)->get(route('projects.manage'))->assertForbidden();
    }
}
