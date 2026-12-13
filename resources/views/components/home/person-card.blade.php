@props(['action', 'name', 'userId', 'label', 'roomId' => null])

<form method="POST" action="{{ $action }}">
    @csrf
    <input type="hidden" name="target" value="{{ hash('sha256', $userId) }}">
    @if ($roomId !== null)
        <input type="hidden" name="room_id" value="{{ $roomId }}">
    @endif
    <button {{ $attributes->class('talk-card') }} type="submit" aria-label="{{ $label }}">
        <x-talk-avatar :name="$name" />
        <span class="min-w-0 flex-1">
            <span class="block truncate text-xs font-bold">{{ $name }}</span>
            {{ $slot }}
        </span>
        <svg class="size-8 shrink-0 rounded-lg bg-talk-surface p-2 text-talk-quiet" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            {{ $icon }}
        </svg>
    </button>
</form>
