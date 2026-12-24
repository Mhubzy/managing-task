<x-layout title="My Profile">
    @php
        $label = 'mb-1.5 block text-sm font-medium text-slate-700';
        $input = 'w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20';
    @endphp

    <div class="mx-auto max-w-2xl">
        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
            <div class="border-b border-slate-200 px-8 py-6">
                <h2 class="text-lg font-semibold text-slate-900">Profile information</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Update your name, email and profile picture. Member since {{ $user->created_at->format('F Y') }}.
                </p>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6 px-8 py-8">
                @csrf
                @method('PATCH')

                {{-- Profile picture --}}
                <div class="flex items-center gap-6">
                    <div class="shrink-0">
                        <img id="avatar-preview" src="{{ $user->avatar_url }}" alt="Profile picture"
                            class="h-24 w-24 rounded-full object-cover shadow ring-4 ring-white {{ $user->avatar_url ? '' : 'hidden' }}">
                        <div id="avatar-initial" class="{{ $user->avatar_url ? 'hidden' : '' }}">
                            <span class="flex h-24 w-24 items-center justify-center rounded-full bg-indigo-100 text-3xl font-semibold text-indigo-700">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </span>
                        </div>
                    </div>

                    <div class="min-w-0">
                        <label for="avatar" class="{{ $label }}">Profile picture</label>
                        <input type="file" name="avatar" id="avatar" accept="image/png,image/jpeg,image/webp"
                            class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
                        <p class="mt-1.5 text-xs text-slate-500">JPG, PNG or WEBP. Maximum 2MB.</p>
                        @error('avatar')
                            <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                        @enderror

                        @if ($user->avatar)
                            <button type="submit" form="remove-avatar-form" class="mt-2 text-sm font-medium text-rose-600 hover:text-rose-500">
                                Remove picture
                            </button>
                        @endif
                    </div>
                </div>

                {{-- Name --}}
                <div>
                    <label for="name" class="{{ $label }}">Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                        class="{{ $input }} {{ $errors->has('name') ? 'border-rose-400' : 'border-slate-300' }}">
                    @error('name')
                        <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="{{ $label }}">Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                        class="{{ $input }} {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-300' }}">
                    @error('email')
                        <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-200 pt-6">
                    <a href="{{ route('tasks.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
                    <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Save changes</button>
                </div>
            </form>

            {{-- Separate form: forms cannot be nested --}}
            @if ($user->avatar)
                <form id="remove-avatar-form" action="{{ route('profile.avatar.destroy') }}" method="POST"
                    onsubmit="return confirm('Remove your profile picture?')">
                    @csrf
                    @method('DELETE')
                </form>
            @endif
        </div>

        {{-- Change password --}}
        <div id="password-card" class="mt-6 rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
            <div class="border-b border-slate-200 px-8 py-6">
                <h2 class="text-lg font-semibold text-slate-900">Change password</h2>
                <p class="mt-1 text-sm text-slate-500">Use a long, unique password that you don't use anywhere else.</p>
            </div>

            <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-6 px-8 py-8">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="{{ $label }}">Current password</label>
                    <input type="password" name="current_password" id="current_password" required autocomplete="current-password"
                        class="{{ $input }} {{ $errors->has('current_password') ? 'border-rose-400' : 'border-slate-300' }}">
                    @error('current_password')
                        <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="{{ $label }}">New password</label>
                    <input type="password" name="password" id="password" required autocomplete="new-password"
                        class="{{ $input }} {{ $errors->has('password') ? 'border-rose-400' : 'border-slate-300' }}">
                    @error('password')
                        <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="{{ $label }}">Confirm new password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required autocomplete="new-password"
                        class="{{ $input }} border-slate-300">
                </div>

                <div class="flex justify-end border-t border-slate-200 pt-6">
                    <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Update password</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('avatar').addEventListener('change', function (event) {
            const file = event.target.files[0];
            if (!file) return;

            const preview = document.getElementById('avatar-preview');
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
            document.getElementById('avatar-initial').classList.add('hidden');
        });
    </script>
</x-layout>
