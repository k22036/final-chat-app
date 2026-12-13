<a class="flex shrink-0 items-center gap-3 desktop:px-2" href="{{ route('home') }}" aria-label="トーク ホーム">
    <span class="grid size-10 place-items-center rounded-2xl bg-talk-brand text-white shadow-talk-button">
        <x-talk-icon class="size-5" />
    </span>
    <span>
        <span class="block text-lg font-bold tracking-tight">talk</span>
        <span class="hidden text-[10px] tracking-widest text-talk-muted desktop:block">YOUR LITTLE CHAT SPACE</span>
    </span>
</a>

<div class="mt-9 mb-7 hidden desktop:block">
    <div class="px-3 pb-3 text-[10px] font-bold tracking-widest text-talk-quiet">メニュー</div>
    <a @class([
        'flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold hover:bg-talk-soft hover:text-talk-dark',
        'bg-talk-soft text-talk-dark' => request()->routeIs('home'),
    ]) href="{{ route('home') }}">
        <svg class="size-4.5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="m4 10 8-6 8 6v9a1 1 0 0 1-1 1h-5v-6h-4v6H5a1 1 0 0 1-1-1v-9Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        ホーム
    </a>
</div>
