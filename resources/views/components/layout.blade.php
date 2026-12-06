<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>{{ $title ?? 'Task Management System' }}</title>
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-white shadow px-6 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-gray-800">Task Management System</h1>

        <ul class="flex gap-6 items-center">
            @auth()
                <li><a href="{{ route('tasks.index') }}" class="text-gray-600 hover:text-blue-600">All Tasks</a></li>
                <li><a href="{{ route('tasks.create') }}" class="text-gray-600 hover:text-blue-600">Add New Task</a></li>
            @endauth

            @guest
                <li><a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600">Login</a></li>
                <li><a href="{{ route('register') }}" class="text-gray-600 hover:text-blue-600">Register</a></li>
            @endguest
        </ul>

        @auth()
            <form action="{{ route('logout') }}" method="post">
                @csrf
                <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-700">
                    Logout
                </button>
            </form>
        @endauth
    </nav>

    <main class="max-w-4xl mx-auto p-6">
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{ $slot }}
    </main>


</body>
</html>
