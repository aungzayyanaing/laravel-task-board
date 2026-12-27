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
}
