<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectManagementTest extends TestCase
{
    use RefreshDatabase;

    private function authenticateOwner(): User
    {
        config([
            'portfolio.owner_email' => 'owner@example.com',
        ]);

        $owner = User::factory()->create([
            'email' => 'owner@example.com',
        ]);

        $this->actingAs($owner);

        return $owner;
    }

    public function test_project_cannot_be_created_without_required_title_and_description(): void
    {
        $this->authenticateOwner();

        $response = $this->from(route('admin.projects.create'))
            ->post(route('admin.projects.store'), [
                'title' => '',
                'description' => '',
                'technologies' => '',
                'sort_order' => 0,
                'is_published' => false,
            ]);

        $response->assertRedirect(route('admin.projects.create'));

        $response->assertSessionHasErrors([
            'title',
            'description',
        ]);

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_portfolio_owner_can_create_a_valid_project(): void
    {
        $this->authenticateOwner();

        $response = $this->post(route('admin.projects.store'), [
            'title' => 'Portfolio Test Project',
            'description' => 'A project created by an automated feature test.',
            'technologies' => 'Laravel, Vue, PostgreSQL',
            'sort_order' => 2,
            'is_published' => true,
        ]);

        $response->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseHas('projects', [
            'title' => 'Portfolio Test Project',
            'description' => 'A project created by an automated feature test.',
            'technologies' => 'Laravel, Vue, PostgreSQL',
            'sort_order' => 2,
            'is_published' => true,
        ]);
    }

    public function test_portfolio_owner_can_update_a_project(): void
    {
        $this->authenticateOwner();

        $project = Project::create([
            'title' => 'Original Project',
            'description' => 'Original description.',
            'technologies' => 'HTML, CSS',
            'sort_order' => 1,
            'is_published' => false,
        ]);

        $response = $this->put(
            route('admin.projects.update', $project),
            [
                'title' => 'Updated Project',
                'description' => 'Updated project description.',
                'technologies' => 'Laravel, Vue',
                'sort_order' => 2,
                'is_published' => true,
            ]
        );

        $response->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'title' => 'Updated Project',
            'description' => 'Updated project description.',
            'technologies' => 'Laravel, Vue',
            'sort_order' => 2,
            'is_published' => true,
        ]);
    }

    public function test_portfolio_owner_can_delete_a_project(): void
    {
        $this->authenticateOwner();

        $project = Project::create([
            'title' => 'Project to Delete',
            'description' => 'This project will be deleted.',
            'technologies' => 'PHP',
            'sort_order' => 0,
            'is_published' => false,
        ]);

        $response = $this->delete(
            route('admin.projects.destroy', $project)
        );

        $response->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseMissing('projects', [
            'id' => $project->id,
        ]);
    }
}
