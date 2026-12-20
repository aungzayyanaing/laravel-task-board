<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskNotesTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_notes_consisting_of_zero_are_shown(): void
    {
        Task::create([
            'title' => 'Count down',
            'notes' => '0',
            'status' => 'todo',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('<p>0</p>', false);
    }
}
