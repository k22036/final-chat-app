@props(['messages', 'partnerName', 'partnerId'])

<section class="flex min-h-0 flex-1 flex-col overflow-auto bg-talk-thread px-3.5 py-5 motion-safe:scroll-smooth tablet:px-[clamp(20px,5vw,68px)] tablet:py-7" id="chat-thread" aria-label="{{ $partnerName }}さんとのメッセージ">
    @forelse ($messages as $message)
        <x-chat.message :message="$message" :incoming="$message['created_by'] === $partnerId" :partner-name="$partnerName" />
    @empty
        <div class="grid flex-1 place-content-center justify-items-center p-6 text-center">
            <span class="mb-4 grid size-17.5 place-items-center rounded-3xl border border-talk-line bg-talk-soft text-talk-accent">
                <x-talk-icon class="size-7" />
            </span>
            <h2 class="text-sm font-bold">最初のメッセージを送ってみましょう</h2>
            <p class="mt-2 text-xs text-talk-muted">気軽なひとことから、会話をはじめてみませんか？</p>
        </div>
    @endforelse
</section>
