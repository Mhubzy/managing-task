<x-layout title="Task Details">
    @php
        $overdue = $task->status === 'pending' && $task->due_date && $task->due_date->lt(today());
    @endphp

    <div class="mx-auto max-w-3xl">
        <a href="{{ route('tasks.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-indigo-600">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
            Back to dashboard
        </a>

        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
            <div class="flex items-start justify-between gap-4 border-b border-slate-200 px-8 py-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Task</p>
                    <h2 class="mt-1 text-2xl font-semibold text-slate-900">{{ $task->title }}</h2>
                </div>

                <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium {{ $task->status === 'completed' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-amber-50 text-amber-700 ring-1 ring-amber-200' }}">
                    <span class="h-1.5 w-1.5 rounded-full {{ $task->status === 'completed' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                    {{ ucfirst($task->status) }}
                </span>
            </div>

            <div class="space-y-6 px-8 py-6">
                <div>
                    <h3 class="text-sm font-medium text-slate-500">Description</h3>
                    <p class="mt-1 whitespace-pre-line text-slate-800">{{ $task->description ?: 'No description provided.' }}</p>
                </div>

                <dl class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-xl bg-slate-50 p-4">
                        <dt class="text-xs font-medium uppercase tracking-wider text-slate-500">Due date</dt>
                        <dd class="mt-1 text-sm font-semibold {{ $overdue ? 'text-rose-600' : 'text-slate-900' }}">
                            {{ $task->due_date ? $task->due_date->format('M j, Y') : 'No due date' }}
                            @if ($overdue)
                                <span class="ml-1 rounded bg-rose-50 px-1.5 py-0.5 text-xs font-medium text-rose-600">Overdue</span>
                            @endif
                        </dd>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-4">
                        <dt class="text-xs font-medium uppercase tracking-wider text-slate-500">Status</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-900">{{ ucfirst($task->status) }}</dd>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-4">
                        <dt class="text-xs font-medium uppercase tracking-wider text-slate-500">Created</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $task->created_at->format('M j, Y') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-200 px-8 py-5">
                @can('update', $task)
                    <form action="{{ route('tasks.updateStatus', $task->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm font-medium text-emerald-700 hover:bg-emerald-100">
                            {{ $task->status === 'pending' ? 'Mark as completed' : 'Reopen task' }}
                        </button>
                    </form>
                    <a href="{{ route('tasks.edit', $task->id) }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Edit task</a>
                @endcan

                @can('delete', $task)
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Delete this task?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-medium text-rose-700 hover:bg-rose-100">Delete</button>
                    </form>
                @endcan
            </div>
        </div>
    </div>
</x-layout>
