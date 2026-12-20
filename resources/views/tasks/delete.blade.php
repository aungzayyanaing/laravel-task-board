<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete task - Task Board</title>
    <link rel="stylesheet" href="{{ asset('css/board.css') }}">
</head>
<body>
<main class="board">
    <header>
        <h1>Delete this task?</h1>
        <p>This cannot be undone.</p>
    </header>

    <article class="task">
        <strong>{{ $task->title }}</strong>
        @if (filled($task->notes))
            <p>{{ $task->notes }}</p>
        @endif
    </article>

    <div class="task-actions">
        <form method="POST" action="{{ route('tasks.destroy', $task) }}">
            @csrf
            @method('DELETE')
            <button class="delete" type="submit">Delete task</button>
        </form>
        <a class="cancel" href="{{ route('tasks.index') }}">Cancel</a>
    </div>
</main>
</body>
</html>
