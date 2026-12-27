<?php

namespace App\Models;

use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class Task extends Model
{
    /** @use HasFactory<TaskFactory> */
    use HasFactory;

    protected $fillable = ['title', 'notes', 'status'];

    public const STATUSES = ['todo', 'doing', 'done'];

    protected static function booted(): void
    {
        static::saving(function (Task $task): void {
            if ($task->status !== null && ! in_array($task->status, self::STATUSES, true)) {
                throw new InvalidArgumentException(
                    "Invalid task status [{$task->status}]; expected one of: ".implode(', ', self::STATUSES).'.'
                );
            }
        });
    }

    public function isDone(): bool
    {
        return $this->status === 'done';
    }
}
