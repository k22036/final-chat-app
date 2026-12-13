@props(['target', 'roomId'])

<div class="border-t border-talk-line p-3 tablet:px-8 tablet:pt-4 tablet:pb-5">
    <form class="flex items-end gap-2.5 rounded-2xl border border-talk-line bg-talk-surface p-2 pl-4 focus-within:border-talk-accent/50 focus-within:ring-3 focus-within:ring-talk-accent/10" method="POST" action="{{ route('add-content') }}">
        @csrf
        <input type="hidden" name="target" value="{{ $target }}">
        <input type="hidden" name="room_id" value="{{ $roomId }}">
        <textarea id="message-content" name="content" rows="1" aria-label="メッセージ" placeholder="メッセージを入力..." required
                  class="max-h-32.5 min-h-10.5 min-w-0 flex-1 resize-none overflow-y-hidden border-0 bg-transparent p-2 pt-3 text-xs leading-relaxed placeholder:text-talk-quiet focus:ring-0 focus:outline-none"></textarea>
        <button class="talk-button size-10.5 shrink-0 p-0" type="submit" aria-label="メッセージを送信" title="送信">
            <svg class="size-4.5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="m21 3-7.2 18-3.5-7.3L3 10.2 21 3ZM10.3 13.7 15 9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>
    </form>
    <p class="mx-1 mt-2 hidden text-[10px] text-talk-quiet tablet:block">Enterで改行、Ctrl / ⌘ + Enterで送信</p>
</div>
