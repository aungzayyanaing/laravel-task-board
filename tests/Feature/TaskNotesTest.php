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

    public function test_line_breaks_in_notes_are_preserved(): void
    {
        Task::create([
            'title' => 'Plan trip',
            'notes' => "First line\nSecond <line>",
            'status' => 'todo',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('<textarea name="notes"', false)
            ->assertSee("First line<br />\nSecond &lt;line&gt;", false);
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

    public function test_notes_that_are_not_valid_utf8_are_rejected(): void
    {
        $this->post('/tasks', [
            'title' => 'Water plants',
            'notes' => "Water the ferns \xFF",
        ])->assertSessionHasErrors('notes');

        $this->assertDatabaseCount('tasks', 0);
    }


    public function test_notes_at_the_limit_with_browser_line_endings_are_accepted(): void
    {
        $notes = str_repeat("abc\r\n", 249).'abcd';

        $this->post('/tasks', ['title' => 'Line endings', 'notes' => $notes])
            ->assertRedirect('/')
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('tasks', ['notes' => str_repeat("abc\n", 249).'abcd']);
    }
    
    public function test_notes_must_not_contain_control_characters(): void
    {
        $this->post('/tasks', [
            'title' => 'Water plants',
            'notes' => "Bad\x07notes",
        ])->assertSessionHasErrors('notes');

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_notes_must_not_contain_c1_control_characters(): void
    {
        $this->post('/tasks', [
            'title' => 'Water plants',
            'notes' => "Bad\u{009B}notes",
        ])->assertSessionHasErrors('notes');

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_notes_must_not_contain_bidi_control_characters(): void
    {
        $this->post('/tasks', [
            'title' => 'Water plants',
            'notes' => "Bad\u{202E}notes",
        ])->assertSessionHasErrors('notes');

        $this->post('/tasks', [
            'title' => 'Water plants',
            'notes' => "Bad\u{2066}notes",
        ])->assertSessionHasErrors('notes');

        $this->assertDatabaseCount('tasks', 0);
    }
}
