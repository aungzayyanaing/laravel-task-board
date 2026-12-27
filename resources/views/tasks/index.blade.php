<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Board</title>
    <link rel="stylesheet" href="{{ asset('css/board.css') }}">
    <noscript><style>.delete-form { display: none; }</style></noscript>
</head>
<body>
<main class="board">
    <header>
        <h1>Task Board</h1>
        <p>A tiny Laravel task board: add a task, move it across statuses, delete it when done.</p>
    </header>

    @if (session('status'))
        <p class="status" role="status">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <div class="errors" role="alert">
            <ul>
                @foreach ($errors->getMessages() as $field => $messages)
                    @foreach ($messages as $error)
                        <li @if ($loop->first) id="{{ $field }}-error" @endif>{{ $error }}</li>
                    @endforeach
                @endforeach
            </ul>
        </div>
    @endif

    <form class="add-form" method="POST" action="{{ route('tasks.store') }}">
        @csrf
        <input type="hidden" name="submission_token" value="{{ $submissionToken }}">
        <input type="text" name="title" value="{{ is_string(old('title')) ? old('title') : '' }}" placeholder="New task title" required maxlength="510" aria-label="New task title" @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
        <textarea name="notes" placeholder="Notes (optional)" maxlength="2000" rows="2" aria-label="Notes (optional)" @error('notes') aria-invalid="true" aria-describedby="notes-error" @enderror>{{ is_string(old('notes')) ? old('notes') : '' }}</textarea>
        <button type="submit">Add task</button>
    </form>

    <section class="columns">
        @foreach (['todo' => 'To do', 'doing' => 'Doing', 'done' => 'Done'] as $status => $label)
            <div class="column">
                <h2>{{ $label }}</h2>
                @forelse ($tasks->where('status', $status) as $task)
                    <article class="task">
                        <strong>{{ $task->title }}</strong>
                        @if (filled($task->notes))
                            <p>{!! nl2br(e($task->notes)) !!}</p>
                        @endif
                        <div class="task-actions">
                            <form method="POST" action="{{ route('tasks.update-status', $task) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status" aria-label="Status for {{ $task->title }}">
                                    @foreach (['todo', 'doing', 'done'] as $option)
                                        <option value="{{ $option }}" @selected($task->status === $option)>
                                            {{ ucfirst($option) }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="move" aria-label="Move {{ $task->title }}">Move</button>
                            </form>
                            <form class="delete-form" method="POST" action="{{ route('tasks.destroy', $task) }}"
                                  onsubmit="return confirm('Delete this task?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete" aria-label="Delete {{ $task->title }}">Delete</button>
                            </form>
                            <noscript><a class="delete" href="{{ route('tasks.confirm-delete', $task) }}" aria-label="Delete {{ $task->title }}">Delete</a></noscript>
                        </div>
                    </article>
                @empty
                    <p class="empty">Nothing here yet.</p>
                @endforelse
            </div>
        @endforeach
    </section>
</main>
</body>
</html>
