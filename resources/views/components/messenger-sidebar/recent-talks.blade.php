@props(['rooms', 'viewer', 'activeRoomId' => null])

<div class="hidden min-h-0 flex-1 flex-col desktop:flex">
    <div class="flex items-center justify-between px-3 pb-3 text-[10px] font-bold text-talk-quiet">
        <span class="tracking-widest">最近のトーク</span>
        <span class="rounded-lg bg-talk-soft px-2 py-1 text-talk-muted">{{ count($rooms) }}</span>
    </div>
    <div class="overflow-auto px-1 pb-3">
        @forelse ($rooms as $room)
            <x-messenger-sidebar.talk-item
                :room="$room"
                :viewer="$viewer"
                :active="$activeRoomId !== null && $activeRoomId === $room->room_id"
            />
        @empty
            <p class="px-3 text-xs leading-relaxed text-talk-quiet">まだトークはありません。ホームから話したい人を選んでみましょう。</p>
        @endforelse
    </div>
</div>
