@php($target = hash('sha256', $user['user_id']))

<x-talk-layout :title="$user['name'].'さんとのトーク'">
    <div class="talk-shell">
        <div class="talk-frame">
            @include('partials.messenger-sidebar', ['rooms' => $rooms, 'activeRoomId' => $room_id])

            <main class="flex min-h-0 flex-col">
                <x-chat.header :name="$user['name']" :target="$target" :room-id="$room_id" />
                <x-chat.thread :messages="$contents" :partner-name="$user['name']" :partner-id="$user['user_id']" />
                <x-chat.composer :target="$target" :room-id="$room_id" />
            </main>
        </div>
    </div>
</x-talk-layout>
