<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class TaskSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_board_includes_a_submission_token(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('name="submission_token"', false);
    }

    public function test_resubmitting_the_same_form_creates_only_one_task(): void
    {
        $submission = [
            'title' => 'Buy milk',
            'submission_token' => (string) Str::uuid(),
        ];

        $this->post('/tasks', $submission)
            ->assertRedirect('/')
            ->assertSessionHas('status', 'Task added.');

        $this->post('/tasks', $submission)
            ->assertRedirect('/')
            ->assertSessionHas('status', 'Task already added.');

        $this->assertDatabaseCount('tasks', 1);
    }

    public function test_resubmitting_with_edited_details_creates_the_edited_task(): void
    {
        $token = (string) Str::uuid();

        $this->post('/tasks', [
            'title' => 'Buy milk',
            'notes' => 'Whole milk',
            'submission_token' => $token,
        ])->assertRedirect('/')
            ->assertSessionHas('status', 'Task added.');

        $edited = [
            'title' => 'Buy oat milk',
            'notes' => 'Unsweetened',
            'submission_token' => $token,
        ];

        $this->post('/tasks', $edited)
            ->assertRedirect('/')
            ->assertSessionHas('status', 'Task added.');

        $this->post('/tasks', $edited)
            ->assertRedirect('/')
            ->assertSessionHas('status', 'Task already added.');

        $this->assertDatabaseCount('tasks', 2);
        $this->assertDatabaseHas('tasks', [
            'title' => 'Buy oat milk',
            'notes' => 'Unsweetened',
        ]);
    }

    public function test_a_fresh_submission_token_can_add_the_same_title_again(): void
    {
        $this->post('/tasks', [
            'title' => 'Buy milk',
            'submission_token' => (string) Str::uuid(),
        ])->assertRedirect('/');

        $this->post('/tasks', [
            'title' => 'Buy milk',
            'submission_token' => (string) Str::uuid(),
        ])->assertRedirect('/');

        $this->assertDatabaseCount('tasks', 2);
    }
}
