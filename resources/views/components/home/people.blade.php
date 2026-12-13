@props(['users'])

<section class="mt-8" id="people" aria-labelledby="people-title">
    <div class="mb-4 flex items-end justify-between gap-4">
        <div>
            <h2 class="font-bold" id="people-title">ユーザー</h2>
            <p class="mt-1 text-xs text-talk-quiet">話したい人を選んでトークをはじめる</p>
        </div>
        <span class="text-xs text-talk-quiet">{{ count($users) }}人</span>
    </div>

    @if (count($users) > 0)
        <div class="grid gap-3 tablet:grid-cols-2 desktop:grid-cols-3">
            @foreach ($users as $user)
                <x-home.person-card
                    :action="route('user')"
                    :name="$user['name']"
                    :user-id="$user['user_id']"
                    :label="$user['name'].'さんのプロフィールを表示'"
                >
                    <span class="mt-1 block truncate text-[10px] text-talk-quiet">プロフィールを見る</span>
                    <x-slot:icon>
                        <path d="m9 18 6-6-6-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                    </x-slot:icon>
                </x-home.person-card>
            @endforeach
        </div>
    @else
        <div class="flex min-h-20 items-center rounded-2xl border border-dashed border-talk-line bg-talk-surface p-4 text-xs text-talk-muted">
            現在、表示できるユーザーはいません。
        </div>
    @endif
</section>
