<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_board_links_to_delete_confirmation_without_javascript(): void
    {
        $task = Task::create([
            'title' => 'Remove me',
            'notes' => 'Only after confirming',
            'status' => 'todo',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('.delete-form { display: none; }', false)
            ->assertSee('<noscript><a class="delete" href="'.route('tasks.confirm-delete', $task).'" aria-label="Delete Remove me">Delete</a></noscript>', false);
    }

    public function test_delete_confirmation_page_shows_task_without_deleting_it(): void
    {
        $task = Task::create([
            'title' => 'Remove me',
            'notes' => 'Only after confirming',
            'status' => 'doing',
        ]);

        $this->get(route('tasks.confirm-delete', $task))
            ->assertOk()
            ->assertSee('Delete this task?')
            ->assertSee('Remove me')
            ->assertSee('Only after confirming')
            ->assertSee('action="'.route('tasks.destroy', $task).'"', false)
            ->assertSee('<input type="hidden" name="_method" value="DELETE">', false)
            ->assertSee('Cancel');

        $this->assertDatabaseHas('tasks', ['id' => $task->id]);
    }

    public function test_task_can_be_deleted_after_confirmation(): void
    {
        $task = Task::create([
            'title' => 'Remove me',
            'status' => 'done',
        ]);

        $this->delete(route('tasks.destroy', $task))
            ->assertRedirect(route('tasks.index'))
            ->assertSessionHas('status', 'Task deleted.');

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_delete_confirmation_for_missing_task_returns_not_found(): void
    {
        $this->get('/tasks/999/delete')->assertNotFound();
    }
}
