@php
    $links = ['dashboard' => __('Dashboard'), 'home' => __('Home')];
    $user = auth()->user();
@endphp

<nav x-data="{ open: false }" class="border-b border-gray-100 bg-white dark:border-gray-700 dark:bg-gray-800">
    <!-- Primary Navigation Menu -->
    <div class="mx-auto flex h-16 max-w-7xl justify-between px-4 sm:px-6 lg:px-8">
        <div class="flex">
            <!-- Logo -->
            <a href="{{ route('dashboard') }}" class="shrink-0 self-center">
                <x-application-logo class="h-9 w-auto fill-current text-gray-800 dark:text-gray-200" />
            </a>

            <!-- Navigation Links -->
            <div class="hidden gap-10 sm:-my-px sm:ms-10 sm:flex">
                @foreach ($links as $routeName => $label)
                    <x-nav-link :href="route($routeName)" :active="request()->routeIs($routeName)">
                        {{ $label }}
                    </x-nav-link>
                @endforeach
            </div>
        </div>

        <!-- Settings Dropdown -->
        <div class="ms-6 hidden items-center sm:flex">
            <x-dropdown>
                <x-slot:trigger>
                    <button type="button" class="inline-flex items-center gap-1 rounded-md border border-transparent px-3 py-2 text-sm/4 font-medium text-gray-500 transition hover:text-gray-700 focus:outline-hidden dark:text-gray-400 dark:hover:text-gray-300">
                        {{ $user->name }}
                        <svg class="size-4 shrink-0 fill-current" viewBox="0 0 20 20" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </x-slot:trigger>

                <x-slot:content>
                    <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-dropdown-link>
                    </form>
                </x-slot:content>
            </x-dropdown>
        </div>

        <!-- Hamburger -->
        <button type="button" aria-label="{{ __('Toggle navigation') }}" :aria-expanded="open" @click="open = !open"
                class="-me-2 self-center rounded-md p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-500 focus:bg-gray-100 focus:text-gray-500 focus:outline-hidden sm:hidden dark:text-gray-500 dark:hover:bg-gray-900 dark:hover:text-gray-400 dark:focus:bg-gray-900 dark:focus:text-gray-400">
            <svg class="size-6" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path x-show="!open" d="M4 6h16M4 12h16M4 18h16" />
                <path x-show="open" style="display: none;" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Responsive Navigation Menu -->
    <div x-show="open" style="display: none;" class="sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @foreach ($links as $routeName => $label)
                <x-responsive-nav-link :href="route($routeName)" :active="request()->routeIs($routeName)">
                    {{ $label }}
                </x-responsive-nav-link>
            @endforeach
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
            <div class="px-4 font-medium">
                <div class="text-gray-800 dark:text-gray-200">{{ $user->name }}</div>
                <div class="text-sm text-gray-500">{{ $user->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">{{ __('Profile') }}</x-responsive-nav-link>
                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
