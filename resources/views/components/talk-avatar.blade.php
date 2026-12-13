@props(['name'])

<span {{ $attributes->class('talk-avatar') }} aria-hidden="true">
    {{ \Illuminate\Support\Str::substr($name, 0, 1) }}
</span>
