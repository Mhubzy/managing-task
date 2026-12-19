<x-layout title="Edit Task">
    @php
        $label = 'mb-1.5 block text-sm font-medium text-slate-700';
        $input = 'w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20';
    @endphp

    <div class="mx-auto max-w-2xl">
        <a href="{{ route('tasks.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-indigo-600">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
            Back to dashboard
        </a>

        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
            <div class="border-b border-slate-200 px-8 py-6">
                <h2 class="text-lg font-semibold text-slate-900">Edit task</h2>
                <p class="mt-1 text-sm text-slate-500">Update the details below and save your changes.</p>
            </div>

            <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="space-y-6 px-8 py-8">
                @csrf
                @method('PUT')

                <div>
                    <label for="title" class="{{ $label }}">Title <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" id="title" value="{{ old('title', $task->title) }}" required
                        class="{{ $input }} {{ $errors->has('title') ? 'border-rose-400' : 'border-slate-300' }}">
                    @error('title')
                        <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="{{ $label }}">Description</label>
                    <textarea name="description" id="description" rows="4"
                        class="{{ $input }} {{ $errors->has('description') ? 'border-rose-400' : 'border-slate-300' }}">{{ old('description', $task->description) }}</textarea>
                    @error('description')
                        <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <label for="due_date" class="{{ $label }}">Due date</label>
                        <input type="date" name="due_date" id="due_date"
                            value="{{ old('due_date', $task->due_date ? $task->due_date->format('Y-m-d') : '') }}"
                            class="{{ $input }} {{ $errors->has('due_date') ? 'border-rose-400' : 'border-slate-300' }}">
                        @error('due_date')
                            <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="status" class="{{ $label }}">Status</label>
                        <select name="status" id="status"
                            class="{{ $input }} {{ $errors->has('status') ? 'border-rose-400' : 'border-slate-300' }}">
                            <option value="pending" {{ old('status', $task->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ old('status', $task->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                        @error('status')
                            <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-200 pt-6">
                    <a href="{{ route('tasks.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
                    <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Update task</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
