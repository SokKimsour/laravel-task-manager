<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase; // wipes database before each test

    // Test 1: User can login and get a token
    public function test_user_can_login(): void
    {
        $user = User::factory()->create([
            'password' => 'password'
        ]);

        $response = $this->postJson('/api/login', [
            'email'    => $user->email,
            'password' => 'password',
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure(['token', 'user']);
    }

    // Test 2: Authenticated user can create a task
    public function test_user_can_create_task(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/api/tasks', [
            'title'       => 'My Test Task',
            'description' => 'Test description',
            'status'      => 'pending',
        ]);

        $response->assertStatus(201)
                 ->assertJsonFragment(['title' => 'My Test Task']);

        $this->assertDatabaseHas('tasks', ['title' => 'My Test Task']);
    }

    // Test 3: User cannot delete another user's task
    public function test_user_cannot_delete_others_task(): void
    {
        $john  = User::factory()->create();
        $jane  = User::factory()->create();
        $task  = Task::factory()->create(['user_id' => $john->id]);

        $response = $this->actingAs($jane)->deleteJson("/api/tasks/{$task->id}");

        $response->assertStatus(403);
    }
}