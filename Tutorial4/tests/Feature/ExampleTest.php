<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/tasks');
    }

    public function test_regular_user_only_sees_their_own_tasks(): void
    {
        $userA = User::factory()->create(['role' => 'user']);
        $userB = User::factory()->create(['role' => 'user']);

        $taskA = Task::create([
            'title' => 'Task A',
            'description' => 'Owned by A',
            'status' => 'pending',
        ]);
        $taskA->forceFill(['user_id' => $userA->id])->save();

        $taskB = Task::create([
            'title' => 'Task B',
            'description' => 'Owned by B',
            'status' => 'pending',
        ]);
        $taskB->forceFill(['user_id' => $userB->id])->save();

        $this->actingAs($userA)
            ->get('/tasks')
            ->assertOk()
            ->assertSee('Task A')
            ->assertDontSee('Task B');
    }
}
