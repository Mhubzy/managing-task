<x-layout>
    <h2 class="text-2xl font-semibold text-gray-800 mb-6"> My Tasks</h2>

    @forelse ($tasks as $task)
        <div class="bg-white rounded-lg shadow p-5 mb-4">

            <div class="flex justify-between items-start">
                <h3 class="text-lg font-semibold text-gray-800">{{ $task->title }}</h3>

                <span class="px-3 py-1 rounded-full text-sm
                    {{ $task->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                    {{ ucfirst($task->status) }}
                </span>
            </div>

            @if ($task->description)
                <p class="text-gray-600 mt-2">{{ $task->description }}</p>
            @endif

            @if ($task->due_date)
                <p class="text-sm text-gray-500 mt-2">Due Date: {{ $task->due_date->format('M j, Y') }}</p>
            @endif

            <div class="flex gap-3 mt-4 items-center">
                @can('update', $task)
                    {{-- Toggle status: PATCH route, so @method('PATCH') is required --}}
                    <form action="{{ route('tasks.updateStatus', $task->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="text-green-600 hover:underline">
                            {{ $task->status === 'pending' ? 'Mark as Completed' : 'Mark as Pending' }}
                        </button>
                    </form>

                @endcan
                @can('view', $task)
                    <a href="{{ route('tasks.show', $task->id) }}" class="text-blue-600 hover:underline">View Task</a>
                @endcan
                @can('update', $task)
                    <a href="{{ route('tasks.edit', $task->id) }}" class="text-blue-600 hover:underline">Edit Task</a>
                @endcan
                @can('delete', $task)
                    {{-- Delete: DELETE route, plus a confirmation popup --}}
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                        onsubmit="return confirm('Delete this task?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Delete Task</button>
                    </form>
                @endcan
            </div>
        </div>
    @empty
        <p class="text-gray-500">No tasks found. Click "Add New Task" to create one.</p>
    @endforelse
</x-layout>
