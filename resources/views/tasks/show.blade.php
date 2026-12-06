<x-layout title="View Task">
    <div class="max-w-xl mx-auto bg-white rounded-lg shadow p-8">

        <div class="flex justify-between items-start mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">{{ $task->title }}</h2>

            <span class="px-3 py-1 rounded-full text-sm
                {{ $task->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                {{ ucfirst($task->status) }}
            </span>
        </div>

        <div class="mb-4">
            <h3 class="block text-sm font-medium text-gray-500 mb-1">Description: </h3>
            <p class="text-gray-800">{{ $task->description ?: 'No description' }}</p>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Due Date: </label>
            <p class="text-gray-800">{{ $task->due_date ? $task->due_date->format('M j, Y') : 'No due date' }}</p>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Created At: </label>
            <p class="text-gray-800">{{ $task->created_at->format('M j, Y') }}</p>
        </div>

        <div class="flex gap-3 items-center">

            <a href="{{ route('tasks.index') }}" class="text-gray-600 hover:underline">
                Back to Tasks
            </a>

            @can('update', $task)
                <a href="{{ route('tasks.edit', $task) }}" class="inline-block bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700">
                    Edit Task
                </a>
            @endcan

            @can('delete', $task)
                <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Delete this task?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white py-2 px-4 rounded hover:bg-red-700">
                        Delete Task
                    </button>
                </form>
            @endcan
        </div>
    </div>
</x-layout>
