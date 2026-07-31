<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_lists_project_tasks(): void
    {
        $project = Project::factory()->create(['name' => 'Alpha']);
        Task::factory()->create([
            'project_id' => $project->id,
            'name' => 'First task',
            'priority' => 1,
        ]);

        $this->get(route('tasks.index', ['project_id' => $project->id]))
            ->assertOk()
            ->assertSee('First task')
            ->assertSee('Alpha');
    }

    public function test_user_can_create_a_task(): void
    {
        $project = Project::factory()->create();

        $this->post(route('tasks.store'), [
            'project_id' => $project->id,
            'name' => 'Ship README',
        ])->assertRedirect(route('tasks.index', ['project_id' => $project->id]));

        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'name' => 'Ship README',
            'priority' => 1,
        ]);
    }

    public function test_user_can_update_a_task(): void
    {
        $project = Project::factory()->create();
        $task = Task::factory()->create([
            'project_id' => $project->id,
            'name' => 'Old name',
            'priority' => 1,
        ]);

        $this->put(route('tasks.update', $task), [
            'project_id' => $project->id,
            'name' => 'New name',
        ])->assertRedirect(route('tasks.index', ['project_id' => $project->id]));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'name' => 'New name',
        ]);
    }

    public function test_user_can_delete_a_task_and_priorities_resequence(): void
    {
        $project = Project::factory()->create();
        $first = Task::factory()->create(['project_id' => $project->id, 'name' => 'A', 'priority' => 1]);
        $second = Task::factory()->create(['project_id' => $project->id, 'name' => 'B', 'priority' => 2]);

        $this->delete(route('tasks.destroy', $first))
            ->assertRedirect(route('tasks.index', ['project_id' => $project->id]));

        $this->assertDatabaseMissing('tasks', ['id' => $first->id]);
        $this->assertDatabaseHas('tasks', ['id' => $second->id, 'priority' => 1]);
    }

    public function test_user_can_reorder_tasks(): void
    {
        $project = Project::factory()->create();
        $first = Task::factory()->create(['project_id' => $project->id, 'name' => 'A', 'priority' => 1]);
        $second = Task::factory()->create(['project_id' => $project->id, 'name' => 'B', 'priority' => 2]);

        $this->postJson(route('tasks.reorder'), [
            'project_id' => $project->id,
            'order' => [$second->id, $first->id],
        ])->assertOk()
            ->assertJson(['message' => 'Task order saved.']);

        $this->assertDatabaseHas('tasks', ['id' => $second->id, 'priority' => 1]);
        $this->assertDatabaseHas('tasks', ['id' => $first->id, 'priority' => 2]);
    }

    public function test_user_can_create_a_project(): void
    {
        $this->post(route('projects.store'), [
            'name' => 'Mobile App',
        ])->assertRedirect();

        $this->assertDatabaseHas('projects', ['name' => 'Mobile App']);
    }

    public function test_index_filters_tasks_by_selected_project(): void
    {
        $alpha = Project::factory()->create(['name' => 'Alpha']);
        $beta = Project::factory()->create(['name' => 'Beta']);

        Task::factory()->create(['project_id' => $alpha->id, 'name' => 'Alpha task', 'priority' => 1]);
        Task::factory()->create(['project_id' => $beta->id, 'name' => 'Beta task', 'priority' => 1]);

        $this->get(route('tasks.index', ['project_id' => $beta->id]))
            ->assertOk()
            ->assertSee('Beta task')
            ->assertDontSee('Alpha task');
    }
}
