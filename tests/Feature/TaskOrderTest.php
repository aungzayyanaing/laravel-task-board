<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_tasks_created_in_the_same_second_list_newest_first(): void
    {
        $createdAt = now();

        Task::forceCreate(['title' => 'Older task', 'status' => 'todo', 'created_at' => $createdAt, 'updated_at' => $createdAt]);
        Task::forceCreate(['title' => 'Newer task', 'status' => 'todo', 'created_at' => $createdAt, 'updated_at' => $createdAt]);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Newer task', 'Older task']);
    }
}
