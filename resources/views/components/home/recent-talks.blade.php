@props(['rooms', 'viewer'])

<section class="mt-8" aria-labelledby="recent-title">
    <div class="mb-4 flex items-end justify-between gap-4">
        <div>
            <h2 class="font-bold" id="recent-title">最近のトーク</h2>
            <p class="mt-1 text-xs text-talk-quiet">いつもの会話に戻りましょう</p>
        </div>
        <span class="text-xs text-talk-quiet">{{ count($rooms) }}件</span>
    </div>

    @if (count($rooms) > 0)
        <div class="grid gap-3 tablet:grid-cols-2 wide:grid-cols-3 tablet:max-wide:[&>form:last-child:nth-child(odd)]:col-span-full">
            @foreach ($rooms as $room)
                @php
                    $viewerIsFirst = $viewer->user_id === $room->user_id1;
                    $otherName = $viewerIsFirst ? $room->name2 : $room->name1;
                    $otherId = $viewerIsFirst ? $room->user_id2 : $room->user_id1;
                    $updatedAt = \Carbon\Carbon::parse($room->last_updated)->timezone('Asia/Tokyo');
                    $preview = $room->last_message
                        ? \Illuminate\Support\Str::limit($room->last_message, 48)
                        : 'メッセージはまだありません';
                @endphp
                <x-home.person-card
                    :action="route('chat')"
                    :name="$otherName"
                    :user-id="$otherId"
                    :room-id="$room->room_id"
                    :label="$otherName.'さんとのトークを開く'"
                    class="min-h-23"
                >
                    <span class="mt-1 block truncate text-[11px] text-talk-muted">{{ $preview }}</span>
                    <span class="mt-1 block truncate text-[10px] text-talk-quiet">{{ $updatedAt->format('n月j日 H:i') }} に更新</span>
                    <x-slot:icon>
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                    </x-slot:icon>
                </x-home.person-card>
            @endforeach
        </div>
    @else
        <div class="flex min-h-20 items-center gap-3 rounded-2xl border border-dashed border-talk-line bg-talk-surface p-4 text-xs text-talk-muted">
            <x-talk-icon class="size-5 shrink-0" />
            まだトークはありません。下のユーザーから、最初の会話をはじめてみましょう。
        </div>
    @endif
</section>
