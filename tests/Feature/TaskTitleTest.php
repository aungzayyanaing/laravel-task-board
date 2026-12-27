<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTitleTest extends TestCase
{
    use RefreshDatabase;

    public function test_title_must_contain_a_visible_character(): void
    {
        $this->post('/tasks', ['title' => "\u{00A0}\u{2003}"])
            ->assertSessionHasErrors('title');

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_title_must_not_contain_control_characters(): void
    {
        $this->post('/tasks', ['title' => "Bad\x00title"])
            ->assertSessionHasErrors('title');

        $this->post('/tasks', ['title' => "Bad\x09title"])
            ->assertSessionHasErrors('title');

        $this->post('/tasks', ['title' => "Bad\x0Atitle"])
            ->assertSessionHasErrors('title');

        $this->post('/tasks', ['title' => "Bad\x0Dtitle"])
            ->assertSessionHasErrors('title');

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_title_must_not_contain_c1_control_characters(): void
    {
        $this->post('/tasks', ['title' => "Bad\u{0085}title"])
            ->assertSessionHasErrors('title');

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_title_must_not_contain_bidi_control_characters(): void
    {
        $this->post('/tasks', ['title' => "Bad\u{202E}title"])
            ->assertSessionHasErrors('title');

        $this->post('/tasks', ['title' => "Bad\u{2066}title"])
            ->assertSessionHasErrors('title');

        $this->assertDatabaseCount('tasks', 0);
}
    
    public function test_board_allows_full_length_astral_plane_title_and_notes(): void
    {
        // Browsers count maxlength in UTF-16 code units, so the form must
        // allow two units for each of the 255 title / 1,000 notes characters.
        $this->get('/')
            ->assertOk()
            ->assertSee('maxlength="510"', false)
            ->assertSee('maxlength="2000"', false);

        $title = str_repeat("\u{1F600}", 255);
        $notes = str_repeat("\u{1F600}", 1000);

        $this->post('/tasks', ['title' => $title, 'notes' => $notes])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('tasks', ['title' => $title, 'notes' => $notes]);
    }
}
