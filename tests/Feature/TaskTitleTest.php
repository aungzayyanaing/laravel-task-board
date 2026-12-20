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
}
