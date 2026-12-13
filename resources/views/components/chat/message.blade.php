@props(['message', 'incoming', 'partnerName'])

@php($sentAt = \Carbon\Carbon::parse($message['created_at']))

<article @class(['my-3 flex items-end gap-2.5', 'justify-end' => ! $incoming])>
    @if ($incoming)
        <x-talk-avatar :name="$partnerName" class="max-tablet:size-8.5" />
    @endif
    <div class="max-w-[82%] tablet:max-w-[min(72%,520px)]">
        <div @class([
            'rounded-2xl border px-3.5 py-2.5 text-xs leading-relaxed wrap-anywhere whitespace-pre-wrap tablet:text-[13px]',
            'rounded-bl-sm border-talk-line bg-talk-surface' => $incoming,
            'rounded-br-sm border-talk-dark bg-talk-outgoing text-white shadow-sm' => ! $incoming,
        ])>{{ $message['content'] }}</div>
        <time @class(['mx-1 mt-1.5 block text-[10px] text-talk-quiet', 'text-right' => ! $incoming]) datetime="{{ $sentAt->toIso8601String() }}">
            {{ $sentAt->timezone('Asia/Tokyo')->format('H:i') }}
        </time>
    </div>
</article>
