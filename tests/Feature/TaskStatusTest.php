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

    public function test_board_offers_a_move_button_when_javascript_is_unavailable(): void
    {
        Task::create(['title' => 'Water the plants']);

        // The status dropdown submits on change, which needs JavaScript;
        // without it there must still be a button to submit the form.
        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSee('<noscript><button type="submit" class="move" aria-label="Move Water the plants">Move</button></noscript>', false);
    }

    public function test_moving_a_task_to_its_current_status_reports_no_move(): void
    {
        $task = Task::create(['title' => 'Already in To do']);

        $this->patch(route('tasks.update-status', $task), ['status' => 'todo'])
            ->assertRedirect(route('tasks.index'))
            ->assertSessionHas('status', 'Task is already in that column.');

        $this->assertSame('todo', $task->refresh()->status);
    }
}
