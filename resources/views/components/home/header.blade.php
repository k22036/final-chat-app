@props(['name'])

<header class="mb-6 flex items-start justify-between gap-5">
    <div>
        <p class="talk-eyebrow">YOUR CHAT SPACE</p>
        <h1 class="talk-heading">こんにちは、{{ $name }}さん</h1>
        <p class="mt-2 text-sm text-talk-muted">大切な人との会話を、ここからはじめましょう。</p>
    </div>
    <div class="hidden items-center gap-2 rounded-xl border border-talk-line bg-talk-surface px-3 py-2.5 text-xs whitespace-nowrap text-talk-muted tablet:flex">
        <svg class="size-4 text-talk-accent" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <rect x="3.5" y="5" width="17" height="16" rx="3" stroke="currentColor" stroke-width="1.7" />
            <path d="M7.5 3v4M16.5 3v4M3.5 9.5h17" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
        </svg>
        {{ now()->timezone('Asia/Tokyo')->format('Y年n月j日') }}
    </div>
</header>
