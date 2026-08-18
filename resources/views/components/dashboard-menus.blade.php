<aside
    :class="isMenuOpen ? 'w-72' : 'w-0'"
    class="overflow-hidden transition-all duration-300 ease-linear border-gray-200 dark:border-gray-700"
>
    <div class="flex justify-between items-center px-4 py-4 bg-gray-200 dark:bg-gray-700">
        <h3 class="text-sm font-bold dark:text-white">MENU</h3>
        <button
            x-on:click="isMenuOpen = !isMenuOpen"
            class="text-gray-500 dark:text-white hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none"
        >
            <x-icons.x-mark />
        </button>
    </div>
    <nav
        x-show="isMenuOpen"
        class="px-4 py-6"
    >
        @if(\Illuminate\Support\Facades\Auth::user()->isAdmin())
            <ul class="mb-6 flex flex-col gap-1.5 dark:text-white" x-data="{ open: {{ request()->routeIs('users') || request()->routeIs('filament.account.auth.profile') ? 'true' : 'false' }} }">
                <button x-on:click="open = ! open" class="flex items-center gap-2.5 group relative rounded-sm px-4 py-2 font-medium duration-300 ease-in-out dark:hover:bg-meta-4">
                    <x-icons.users />
                    <span>{{ __('Users') }}</span>  <!-- Wrap text in span for styling -->
                    <x-icons.arrow-down />
                </button>

                <li class="pl-10 dark:text-white" x-show="open">
                    <x-nav-link href="{{ route('users') }}" :active="request()->routeIs('users')">
                        {{ __('Users') }}
                    </x-nav-link>
                </li>
                <li class="pl-10" x-show="open">
                    <x-nav-link href="{{ filament()->getPanel('account')->getProfileUrl() }}" :active="request()->routeIs('filament.account.auth.profile')">
                        {{ __('Profile') }}
                    </x-nav-link>
                </li>
            </ul>
            <ul class="mb-6 flex flex-col gap-1.5 dark:text-white" x-data="{ open: {{ request()->routeIs('settings.performance') ? 'true' : 'false' }} }">
                <button x-on:click="open = ! open" class="flex items-center gap-2.5 group relative rounded-sm px-4 py-2 font-medium duration-300 ease-in-out dark:hover:bg-meta-4">
                    <x-icons.wrench-screwdriver />
                    <span>{{ __('Settings') }}</span>  <!-- Wrap text in span for styling -->
                    <x-icons.arrow-down />
                </button>
                <li class="pl-10" x-show="open">
                    <x-nav-link href="{{ route('settings.performance') }}" :active="request()->routeIs('settings.performance')">
                        {{ __('Performance') }}
                    </x-nav-link>
                </li>
            </ul>
        @endif
        <div class="my-6 border-t border-gray-300 dark:border-gray-700"></div>
        @if(\Illuminate\Support\Facades\Auth::user()->isUser())
            <ul class="mb-6 flex flex-col gap-1.5 dark:text-white" x-data="{ open: {{ request()->routeIs('programs.index') || request()->routeIs('programs.subscribed') ? 'true' : 'false' }} }">
                <button x-on:click="open = ! open" class="flex items-center gap-2.5 group relative rounded-sm px-4 py-2 font-medium duration-300 ease-in-out dark:hover:bg-meta-4">
                    <x-icons.newspaper />
                    <span>{{ __('Programs') }}</span>  <!-- Wrap text in span for styling -->
                    <x-icons.arrow-down />
                </button>
                <li class="pl-10" x-show="open">
                    <x-nav-link href="{{ route('programs.index') }}" :active="request()->routeIs('programs.index')">
                        {{ __('Index Programs') }}
                    </x-nav-link>
                </li>
                <li class="pl-10" x-show="open">
                    <x-nav-link href="{{ route('programs.subscribed') }}" :active="request()->routeIs('programs.subscribed')">
                        {{ __('My Subscriptions') }}
                    </x-nav-link>
                </li>
            </ul>
            <ul class="mb-6 flex flex-col gap-1.5 dark:text-white">
                <li class="pl-10">
                    <x-nav-link href="{{ route('reviews.create') }}" :active="request()->routeIs('reviews.create')">
                        {{ __('Create Review') }}
                    </x-nav-link>
                </li>
            </ul>
            <ul class="mb-6 flex flex-col gap-1.5 dark:text-white">
                <li class="pl-10">
                    <x-nav-link href="{{ filament()->getPanel('account')->getProfileUrl() }}" :active="request()->routeIs('filament.account.auth.profile')">
                        {{ __('Profile') }}
                    </x-nav-link>
                </li>
            </ul>
        @endif
    </nav>
</aside>
