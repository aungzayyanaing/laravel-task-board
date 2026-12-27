<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class TaskController extends Controller
{
    public function index(): View
    {
        $tasks = Task::latest()->orderByDesc('id')->get();
        $submissionToken = (string) Str::uuid();

        return view('tasks.index', compact('tasks', 'submissionToken'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (is_string($request->input('notes'))) {
            $request->merge(['notes' => str_replace(["\r\n", "\r"], "\n", $request->input('notes'))]);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255|regex:/[\p{L}\p{N}\p{P}\p{S}]/u|not_regex:/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F\x{0080}-\x{009F}\x{202A}-\x{202E}\x{2066}-\x{2069}]/u',
            'notes' => 'nullable|string|max:1000|regex:/\A[\s\S]*\z/u|not_regex:/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F\x{0080}-\x{009F}\x{202A}-\x{202E}\x{2066}-\x{2069}]/u',
            'submission_token' => 'nullable|uuid',
        ]);

        if (isset($validated['notes']) && preg_match('/[\p{L}\p{N}\p{P}\p{S}]/u', $validated['notes']) === 0) {
            $validated['notes'] = null;
        }

        $submissionToken = $validated['submission_token'] ?? null;
        unset($validated['submission_token']);

        $submissionKey = $submissionToken === null ? null : 'task-submission:'.$submissionToken.':'.hash('sha256', json_encode([
            $validated['title'],
            $validated['notes'] ?? null,
        ], JSON_THROW_ON_ERROR));

        if ($submissionKey !== null && ! Cache::add($submissionKey, true, now()->addDay())) {
            return redirect()->route('tasks.index')->with('status', 'Task already added.');
        }

        try {
            Task::create($validated + ['status' => 'todo']);
        } catch (Throwable $exception) {
            if ($submissionKey !== null) {
                Cache::forget($submissionKey);
            }

            throw $exception;
        }

        return redirect()->route('tasks.index')->with('status', 'Task added.');
    }

    public function updateStatus(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|string|in:todo,doing,done',
        ]);

        if ($task->status === $validated['status']) {            
            return redirect()->route('tasks.index')->with('status', 'Task is already in that column.');    
        } 
        
        $task->update($validated);

        return redirect()->route('tasks.index')->with('status', 'Task updated.');
    }

    public function confirmDelete(Task $task): View
    {
        return view('tasks.delete', compact('task'));
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('status', 'Task deleted.');
    }
}
if (is_string($request->input('notes'))) {
            $request->merge(['notes' => str_replace(["\r\n", "\r"], "\n", $request->input('notes'))]);
        

