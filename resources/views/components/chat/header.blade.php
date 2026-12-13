@props(['name', 'target', 'roomId'])

<header class="flex items-center justify-between gap-3 border-b border-talk-line px-4 py-3 tablet:px-8 tablet:py-5">
    <div class="flex min-w-0 items-center gap-3">
        <x-talk-avatar :name="$name" class="size-13 text-lg" />
        <div class="min-w-0">
            <h1 class="truncate text-sm font-bold">{{ $name }}</h1>
            <p class="mt-1.5 flex items-center gap-1.5 text-[10px] text-talk-quiet">
                <span class="size-1.5 rounded-full bg-talk-accent/50" aria-hidden="true"></span>
                トーク
            </p>
        </div>
    </div>
    <form class="shrink-0" method="POST" action="{{ route('chat') }}">
        @csrf
        <input type="hidden" name="target" value="{{ $target }}">
        <input type="hidden" name="room_id" value="{{ $roomId }}">
        <button class="talk-icon-button" type="submit" aria-label="会話を更新" title="会話を更新">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M20 7v5h-5M4.9 9A7.5 7.5 0 0 1 18 6.5L20 8M4 17v-5h5m10.1 3A7.5 7.5 0 0 1 6 17.5L4 16" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>
    </form>
</header>
