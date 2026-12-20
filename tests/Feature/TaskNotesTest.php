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

    public function test_blank_unicode_notes_are_stored_as_null(): void
    {
        $this->post('/tasks', [
            'title' => 'Water plants',
            'notes' => "\u{00A0}\u{2003}",
        ])->assertRedirect('/');

        $this->assertDatabaseHas('tasks', [
            'title' => 'Water plants',
            'notes' => null,
        ]);
    }
}
