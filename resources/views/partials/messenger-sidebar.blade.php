@php($viewer = Auth::user())

<aside class="flex min-h-0 border-talk-line bg-talk-surface p-5 max-desktop:items-center max-desktop:justify-between max-desktop:gap-3 max-desktop:border-b max-desktop:py-3 desktop:flex-col desktop:border-r desktop:pt-7" aria-label="メインナビゲーション">
    <x-messenger-sidebar.navigation />
    <x-messenger-sidebar.recent-talks :$rooms :$viewer :active-room-id="$activeRoomId ?? null" />
    <x-messenger-sidebar.account :name="$viewer->name" />
</aside>
