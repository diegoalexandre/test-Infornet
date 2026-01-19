<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_tasks(): void
    {
        Task::factory()->count(3)->create();

        $response = $this->getJson('/api/tasks');

        $response->assertOk()
            ->assertJsonStructure(['data', 'links', 'meta'])
            ->assertJsonCount(3, 'data');
    }

    public function test_it_shows_a_single_task(): void
    {
        $task = Task::factory()->create();

        $response = $this->getJson("/api/tasks/{$task->id}");

        $response->assertOk()
            ->assertJsonPath('data.id', $task->id)
            ->assertJsonPath('data.title', $task->title);
    }

    public function test_it_creates_a_task(): void
    {
        $payload = [
            'title' => 'Code review dos estagiarios',
            'description' => 'Revisar PRs da equipe junior',
        ];

        $response = $this->postJson('/api/tasks', $payload);

        $response->assertCreated()
            ->assertJsonPath('data.title', $payload['title'])
            ->assertJsonPath('data.completed', false);

        $this->assertDatabaseHas('tasks', [
            'title' => $payload['title'],
            'description' => $payload['description'],
        ]);
    }

    public function test_it_validates_store_payload(): void
    {
        $response = $this->postJson('/api/tasks', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_it_updates_a_task(): void
    {
        $task = Task::factory()->create([
            'completed' => false,
        ]);

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'completed' => true,
        ]);

        $response->assertOk()
            ->assertJsonPath('data.completed', true);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'completed' => true,
        ]);
    }

    public function test_it_requires_at_least_one_field_on_update(): void
    {
        $task = Task::factory()->create();

        $response = $this->putJson("/api/tasks/{$task->id}", []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['task']);
    }

    public function test_it_deletes_a_task(): void
    {
        $task = Task::factory()->create();

        $response = $this->deleteJson("/api/tasks/{$task->id}");

        $response->assertNoContent();

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }

    public function test_it_toggles_completion(): void
    {
        $task = Task::factory()->create([
            'completed' => false,
        ]);

        $response = $this->patchJson("/api/tasks/{$task->id}/toggle");

        $response->assertOk()
            ->assertJsonPath('data.completed', true);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'completed' => true,
        ]);
    }
}
