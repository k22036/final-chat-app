@props(['room', 'active'])

@php
    $updatedAt = \Carbon\Carbon::parse($room->last_updated)->timezone('Asia/Tokyo');
    $preview = $room->last_message
        ? \Illuminate\Support\Str::limit($room->last_message, 36)
        : 'メッセージはまだありません';
@endphp

<form method="POST" action="{{ route('chat') }}">
    @csrf
    <input type="hidden" name="target" value="{{ hash('sha256', $room->partner_id) }}">
    <input type="hidden" name="room_id" value="{{ $room->room_id }}">
    <button @class([
        'flex min-h-17.5 w-full cursor-pointer items-center gap-2.5 rounded-xl p-2 text-left hover:bg-talk-soft',
        'bg-talk-soft' => $active,
    ]) type="submit">
        <x-talk-avatar :name="$room->partner_name" class="text-xs" />
        <span class="min-w-0 flex-1">
            <span class="flex items-center justify-between gap-2">
                <span class="truncate text-xs font-bold">{{ $room->partner_name }}</span>
                <time class="shrink-0 text-[10px] text-talk-quiet" datetime="{{ $updatedAt->toIso8601String() }}">{{ $updatedAt->isToday() ? $updatedAt->format('H:i') : $updatedAt->format('n/j') }}</time>
            </span>
            <span class="mt-1 block truncate text-[10px] text-talk-quiet">{{ $preview }}</span>
        </span>
    </button>
</form>
