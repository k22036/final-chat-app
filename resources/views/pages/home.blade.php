@php($viewer = Auth::user())

<x-talk-layout title="ホーム">
    <div class="talk-shell">
        <div class="talk-frame">
            @include('partials.messenger-sidebar', ['rooms' => $rooms])

            <main class="overflow-auto px-5 py-6 tablet:p-8 desktop:p-[clamp(28px,4.2vw,58px)]">
                <x-home.header :name="$viewer->name" />
                <x-home.welcome />
                <x-home.recent-talks :rooms="$rooms" :viewer="$viewer" />
                <x-home.people :users="$users" />
            </main>
        </div>
    </div>
</x-talk-layout>
