@props(['title'])

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f0f6f3">
    <title>{{ $title }} | talk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-svh min-w-80 bg-talk-canvas font-talk text-talk-ink antialiased">
    {{ $slot }}
</body>
</html>
