<x-talk-layout :title="$user['name'].'さん'">
    <div class="grid min-h-svh place-items-center p-5 tablet:p-8">
        <main class="w-full max-w-110 rounded-3xl border border-white/80 bg-white p-7 text-center shadow-talk-frame">
            <div class="mb-8 text-left">
                <a class="inline-flex items-center gap-2 text-xs font-semibold text-[#52675f] hover:text-talk-dark" href="{{ route('home') }}">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="m15 18-6-6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    ホームに戻る
                </a>
            </div>
            <x-talk-avatar :name="$user['name']" class="mx-auto mb-5 size-24 rounded-4xl bg-talk-brand text-3xl text-white" />
            <p class="talk-eyebrow">TALK PROFILE</p>
            <h1 class="text-2xl font-bold tracking-tight">{{ $user['name'] }}</h1>
            <p class="mt-2 mb-7 text-xs text-talk-muted">talkでつながっているユーザー</p>

            <form method="POST" action="{{ route('chat') }}">
                @csrf
                <input type="hidden" name="target" value="{{ hash('sha256', $user['user_id']) }}">
                <button class="talk-button min-h-12 px-5" type="submit">
                    <x-talk-icon class="size-4" />
                    トークをはじめる
                </button>
            </form>
        </main>
    </div>
</x-talk-layout>
