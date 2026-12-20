<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_string_status_is_rejected_without_changing_the_task(): void
    {
        $task = Task::create(['title' => 'Keep me in To do']);

        // Laravel's `in` rule alone accepts an array of allowed values,
        // which would reach Task::update() as an array.
        $this->patch(route('tasks.update-status', $task), ['status' => ['doing']])
            ->assertSessionHasErrors('status');

        $this->assertSame('todo', $task->refresh()->status);
    }
}
