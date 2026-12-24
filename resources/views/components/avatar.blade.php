@props(['user', 'size' => 'h-10 w-10', 'text' => 'text-sm'])

@if ($user->avatar_url)
    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
        class="{{ $size }} shrink-0 rounded-full object-cover">
@else
    <span class="{{ $size }} {{ $text }} flex shrink-0 items-center justify-center rounded-full bg-indigo-100 font-semibold text-indigo-700">
        {{ strtoupper(substr($user->name, 0, 1)) }}
    </span>
@endif
