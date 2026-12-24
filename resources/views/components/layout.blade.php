<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>{{ $title ?? 'Dashboard' }} | Task Management System</title>
</head>

<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">

    @php
        $navBase = 'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition';
        $navOn = 'bg-indigo-600 text-white shadow-sm';
        $navOff = 'text-slate-400 hover:bg-slate-800 hover:text-white';
        $status = request('status');
        $onList = request()->routeIs('tasks.index');
    @endphp

    {{-- The Logged-in Layout --}}
    @auth
        <div class="min-h-screen">

            {{-- Sidebar (desktop) --}}
            <aside class="hidden bg-slate-900 lg:fixed lg:inset-y-0 lg:flex lg:w-64 lg:flex-col">
                {{-- The brand Block --}}
                <div class="flex items-center gap-3 px-6 py-6">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-500 text-lg font-bold text-white">T</span>
                    <div>
                        <p class="font-semibold leading-tight text-white">Task Manager</p>
                        <p class="text-xs text-slate-400">Stay on top of your work</p>
                    </div>
                </div>

                {{-- The New Task button --}}
                <div class="px-4">
                    <a href="{{ route('tasks.create') }}"
                    class="flex items-center justify-center gap-2 rounded-lg bg-indigo-500 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-400">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        New Task
                    </a>
                </div>

                {{-- The menu links --}}
                <nav class="mt-6 flex-1 space-y-1 px-4">
                    <p class="px-3 pb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">Menu</p>

                    <a href="{{ route('tasks.index') }}" class="{{ $navBase }} {{ $onList && ! $status ? $navOn : $navOff }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>
                        Dashboard
                    </a>

                    <a href="{{ route('tasks.index', ['status' => 'pending']) }}" class="{{ $navBase }} {{ $onList && $status === 'pending' ? $navOn : $navOff }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        Pending
                    </a>

                    <a href="{{ route('tasks.index', ['status' => 'completed']) }}" class="{{ $navBase }} {{ $onList && $status === 'completed' ? $navOn : $navOff }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        Completed
                    </a>

                    <p class="px-3 pb-2 pt-6 text-xs font-semibold uppercase tracking-wider text-slate-500">Account</p>

                    <a href="{{ route('profile.edit') }}" class="{{ $navBase }} {{ request()->routeIs('profile.*') ? $navOn : $navOff }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                        My Profile
                    </a>
                </nav>

                {{-- The user block and logout --}}
                <div class="border-t border-slate-800 p-4">
                    <a href="{{ route('profile.edit') }}" class="mb-3 flex items-center gap-3 rounded-lg p-1 hover:bg-slate-800">
                        <x-avatar :user="Auth::user()" size="h-9 w-9" />
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-white">{{ Auth::user()->name }}</p>
                            <p class="truncate text-xs text-slate-400">{{ Auth::user()->email }}</p>
                        </div>
                    </a>

                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button type="submit" class="{{ $navBase }} {{ $navOff }} w-full">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" /></svg>
                            Log out
                        </button>
                    </form>
                </div>
            </aside>

            {{-- The Content Column --}}
            <div class="lg:pl-64">

                {{-- Mobile bar --}}
                <div class="flex items-center justify-between gap-4 bg-slate-900 px-4 py-3 lg:hidden">
                    <span class="font-semibold text-white">Task Manager</span>
                    <nav class="flex items-center gap-4 overflow-x-auto text-sm text-slate-300">
                        <a href="{{ route('tasks.index') }}">Dashboard</a>
                        <a href="{{ route('tasks.index', ['status' => 'pending']) }}">Pending</a>
                        <a href="{{ route('tasks.index', ['status' => 'completed']) }}">Done</a>
                        <a href="{{ route('tasks.create') }}">New</a>
                        <a href="{{ route('profile.edit') }}">Profile</a>
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            <button type="submit">Log out</button>
                        </form>
                    </nav>
                </div>

                {{-- Top bar --}}
                <header class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-200 bg-white/80 px-6 py-4 backdrop-blur lg:px-8">
                    <div>
                        <h1 class="text-xl font-semibold text-slate-900">{{ $title ?? 'Dashboard' }}</h1>
                        <p class="text-sm text-slate-500">{{ now()->format('l, j F Y') }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <x-avatar :user="Auth::user()" size="h-10 w-10" />
                        <span class="hidden text-sm font-medium text-slate-700 sm:block">{{ Auth::user()->name }}</span>
                    </div>
                </header>

                {{-- The main area and the flash message --}}
                <main class="mx-auto max-w-6xl p-6 lg:p-8">
                    @if (session('success'))
                        <div class="mb-6 rounded-lg border-l-4 border-emerald-500 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>
    @endauth

    {{-- The Logged-out Layout --}}
    @guest
        <div class="flex min-h-screen flex-col items-center justify-center bg-slate-900 px-4 py-12">
            <div class="mb-8 flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-500 text-xl font-bold text-white">T</span>
                <div>
                    <p class="text-xl font-semibold text-white">Task Manager</p>
                    <p class="text-sm text-slate-400">Stay on top of your work</p>
                </div>
            </div>

            <div class="w-full max-w-md">
                @if (session('success'))
                    <div class="mb-4 rounded-lg border-l-4 border-emerald-500 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                {{ $slot }}
            </div>
        </div>
    @endguest

</body>
</html>
