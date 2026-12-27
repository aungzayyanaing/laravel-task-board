<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskValidationAlertTest extends TestCase
{
    use RefreshDatabase;

    public function test_validation_errors_are_announced_with_an_alert_role(): void
    {
        $this->followingRedirects()
            ->from('/')
            ->post(route('tasks.store'), ['title' => ''])
            ->assertOk()
            ->assertSee('class="errors" role="alert"', false);
    }

    public function test_validation_errors_are_linked_to_their_fields(): void
    {
        $this->followingRedirects()
            ->from('/')
            ->post(route('tasks.store'), ['title' => '', 'notes' => str_repeat('a', 1001)])
            ->assertOk()
            ->assertSee('id="title-error"', false)
            ->assertSee('aria-invalid="true" aria-describedby="title-error"', false)
            ->assertSee('id="notes-error"', false)
            ->assertSee('aria-invalid="true" aria-describedby="notes-error"', false);
    }
}
