<?php

namespace App\Http\Controllers;
use App\Models\Task;
use App\Http\Requests\TaskRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;


class TaskController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $allTasks = $user->tasks()->latest()->get();

        $stats = [
            'total' => $allTasks->count(),
            'pending' => $allTasks->where('status', 'pending')->count(),
            'completed' => $allTasks->where('status', 'completed')->count(),
            'overdue' => $allTasks->filter(
                fn ($task) => $task->status === 'pending' && $task->due_date?->lt(today())
            )->count(),
        ];

        $filter = in_array($request->query('status'), ['pending', 'completed'])
            ? $request->query('status')
            : null;

        $tasks = $filter ? $allTasks->where('status', $filter) : $allTasks;

        return view('tasks.index', [
            'tasks' => $tasks,
            'stats' => $stats,
            'filter' => $filter,
        ]);
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function show(Task $task)
    {
        Gate::authorize('view', $task);
        return view('tasks.show', ['task' => $task]);
    }

    public function store(TaskRequest $request)
    {
        $request->user()->tasks()->create([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'status' => $request->validated()['status'] ?? 'pending',
            ]);
        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    public function edit(Task $task)
    {
        Gate::authorize('update', $task);
        return view('tasks.edit', ['task' => $task]);
    }

    public function update(TaskRequest $request, Task $task)
    {
        Gate::authorize('update', $task);
        $task->update($request->validated());
        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }

    public function toggleStatus(Task $task)
    {
        Gate::authorize('update', $task);
        $task->toggleStatus();
        return redirect()->back()->with('success', 'Task status updated successfully.');
    }

}
