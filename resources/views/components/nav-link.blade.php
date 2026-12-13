@props(['active' => false])

<a {{ $attributes->class([
    'inline-flex items-center border-b-2 px-1 pt-1 text-sm/5 font-semibold transition focus:outline-hidden',
    'border-indigo-400 text-gray-950 focus:border-indigo-700 dark:border-indigo-600 dark:text-white' => $active,
    'border-transparent text-gray-700 hover:border-gray-300 hover:text-gray-950 focus:border-gray-300 focus:text-gray-950 dark:text-gray-200 dark:hover:border-gray-600 dark:hover:text-white dark:focus:border-gray-600 dark:focus:text-white' => ! $active,
]) }}>
    {{ $slot }}
</a>
