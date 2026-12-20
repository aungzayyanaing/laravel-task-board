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
}
