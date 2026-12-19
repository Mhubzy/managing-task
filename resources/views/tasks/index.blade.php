<x-layout title="Dashboard">

    @php
        $heading = match ($filter) {
            'pending' => 'Pending tasks',
            'completed' => 'Completed tasks',
            default => 'All tasks',
        };
        $percent = $stats['total'] > 0 ? round($stats['completed'] / $stats['total'] * 100) : 0;
        $tab = 'rounded-md px-3 py-1.5 text-sm font-medium';
    @endphp

    {{-- Summary cards --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border-l-4 border-indigo-500 bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm font-medium text-slate-500">Total tasks</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['total'] }}</p>
        </div>
        <div class="rounded-2xl border-l-4 border-amber-400 bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm font-medium text-slate-500">Pending</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['pending'] }}</p>
        </div>
        <div class="rounded-2xl border-l-4 border-emerald-500 bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm font-medium text-slate-500">Completed</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['completed'] }}</p>
        </div>
        <div class="rounded-2xl border-l-4 border-rose-500 bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm font-medium text-slate-500">Overdue</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['overdue'] }}</p>
        </div>
    </div>

    {{-- Progress --}}
    <div class="mt-4 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
        <div class="flex items-center justify-between text-sm">
            <span class="font-medium text-slate-700">Overall progress</span>
            <span class="font-semibold text-slate-900">{{ $percent }}%</span>
        </div>
        <div class="mt-3 h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
            <div class="h-full rounded-full bg-indigo-500" style="width: {{ $percent }}%"></div>
        </div>
        <p class="mt-2 text-xs text-slate-500">{{ $stats['completed'] }} of {{ $stats['total'] }} tasks completed</p>
    </div>

    {{-- Tasks table --}}
    <div class="mt-8 rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 px-6 py-4">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">{{ $heading }}</h2>
                <p class="text-sm text-slate-500">{{ $tasks->count() }} {{ Str::plural('task', $tasks->count()) }} shown</p>
            </div>

            <div class="flex items-center gap-3">
                <div class="flex gap-1 rounded-lg bg-slate-100 p-1">
                    <a href="{{ route('tasks.index') }}" class="{{ $tab }} {{ ! $filter ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">All</a>
                    <a href="{{ route('tasks.index', ['status' => 'pending']) }}" class="{{ $tab }} {{ $filter === 'pending' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">Pending</a>
                    <a href="{{ route('tasks.index', ['status' => 'completed']) }}" class="{{ $tab }} {{ $filter === 'completed' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">Completed</a>
                </div>
                <a href="{{ route('tasks.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">+ New Task</a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Task</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Due date</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($tasks as $task)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4">
                                <a href="{{ route('tasks.show', $task->id) }}" class="font-medium text-slate-900 hover:text-indigo-600">{{ $task->title }}</a>
                                @if ($task->description)
                                    <p class="mt-0.5 max-w-md truncate text-sm text-slate-500">{{ $task->description }}</p>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-sm">
                                @if ($task->due_date)
                                    <span class="{{ $task->status === 'pending' && $task->due_date->lt(today()) ? 'font-medium text-rose-600' : 'text-slate-600' }}">
                                        {{ $task->due_date->format('M j, Y') }}
                                    </span>
                                @else
                                    <span class="text-slate-400">No due date</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium {{ $task->status === 'completed' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-amber-50 text-amber-700 ring-1 ring-amber-200' }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $task->status === 'completed' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                    {{ ucfirst($task->status) }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center justify-end gap-1">
                                    @can('update', $task)
                                        <form action="{{ route('tasks.updateStatus', $task->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded-md px-2.5 py-1.5 text-xs font-medium text-emerald-600 hover:bg-emerald-50">
                                                {{ $task->status === 'pending' ? 'Complete' : 'Reopen' }}
                                            </button>
                                        </form>
                                    @endcan
                                    @can('view', $task)
                                        <a href="{{ route('tasks.show', $task->id) }}" class="rounded-md px-2.5 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-100">View</a>
                                    @endcan
                                    @can('update', $task)
                                        <a href="{{ route('tasks.edit', $task->id) }}" class="rounded-md px-2.5 py-1.5 text-xs font-medium text-indigo-600 hover:bg-indigo-50">Edit</a>
                                    @endcan
                                    @can('delete', $task)
                                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Delete this task?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-md px-2.5 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50">Delete</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <p class="text-sm font-medium text-slate-900">No tasks found</p>
                                <p class="mt-1 text-sm text-slate-500">Create a task to get started.</p>
                                <a href="{{ route('tasks.create') }}" class="mt-4 inline-flex rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">+ New Task</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout>
