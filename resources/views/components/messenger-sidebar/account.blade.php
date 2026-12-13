@props(['name'])

<div class="flex min-w-0 items-center gap-2 desktop:border-t desktop:border-talk-line desktop:pt-4">
    <a class="flex min-w-0 flex-1 items-center gap-2 rounded-xl p-1 hover:bg-talk-soft desktop:p-2" href="{{ route('profile.edit') }}">
        <x-talk-avatar :name="$name" class="bg-talk-brand text-xs text-white max-desktop:size-8.5" />
        <span class="min-w-0">
            <span class="block truncate text-xs font-bold">{{ $name }}</span>
            <span class="block truncate text-[10px] text-talk-muted">プロフィール</span>
        </span>
    </a>
    <form class="shrink-0" method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="talk-icon-button" type="submit" aria-label="ログアウト" title="ログアウト">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M10 17l5-5-5-5M15 12H3m9-7h5a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>
    </form>
</div>
