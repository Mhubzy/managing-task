<x-layout title="Register">
    @php
        $label = 'mb-1.5 block text-sm font-medium text-slate-700';
        $input = 'w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20';
    @endphp

    <div class="rounded-2xl bg-white p-8 shadow-2xl">
        <h2 class="text-2xl font-semibold text-slate-900">Create your account</h2>
        <p class="mt-1 text-sm text-slate-500">Start organising your tasks in a minute.</p>

        <form action="{{ route('register.store') }}" method="POST" class="mt-8 space-y-5">
            @csrf

            <div>
                <label for="name" class="{{ $label }}">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                    class="{{ $input }} {{ $errors->has('name') ? 'border-rose-400' : 'border-slate-300' }}">
                @error('name')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="{{ $label }}">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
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

            <div>
                <label for="password_confirmation" class="{{ $label }}">Confirm password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                    class="{{ $input }} {{ $errors->has('password_confirmation') ? 'border-rose-400' : 'border-slate-300' }}">
                @error('password_confirmation')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                Create account
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            Already have an account?
            <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:text-indigo-500">Log in</a>
        </p>
    </div>
</x-layout>
