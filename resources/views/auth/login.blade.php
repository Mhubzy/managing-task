<x-layout title="Login">
    @php
        $label = 'mb-1.5 block text-sm font-medium text-slate-700';
        $input = 'w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20';
    @endphp

    <div class="rounded-2xl bg-white p-8 shadow-2xl">
        <h2 class="text-2xl font-semibold text-slate-900">Welcome back</h2>
        <p class="mt-1 text-sm text-slate-500">Log in to manage your tasks.</p>

        <form action="{{ route('login.store') }}" method="POST" class="mt-8 space-y-5">
            @csrf

            <div>
                <label for="email" class="{{ $label }}">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                    class="{{ $input }} {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-300' }}">
                @error('email')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="{{ $label }}">Password</label>
                <input type="password" name="password" id="password" required
                    class="{{ $input }} {{ $errors->has('password') ? 'border-rose-400' : 'border-slate-300' }}">
                @error('password')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="remember" id="remember" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                <label for="remember" class="ml-2 text-sm text-slate-600">Remember me</label>
            </div>

            <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                Log in
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            Don't have an account?
            <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-500">Create one</a>
        </p>
    </div>
</x-layout>
