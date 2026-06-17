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
            <ul class="mb-6 flex flex-col gap-1.5 dark:text-white" x-data="{ open: {{ request()->routeIs('pages.list') || request()->routeIs('pages.create') ? 'true' : 'false' }} }">
                <button x-on:click="open = ! open" class="flex items-center gap-2.5 group relative rounded-sm px-4 py-2 font-medium duration-300 ease-in-out dark:hover:bg-meta-4">
                    <x-icons.document-chart-bar />
                    <span>{{ __('Pages') }}</span>  <!-- Wrap text in span for styling -->
                    <x-icons.arrow-down />
                </button>

                <li class="pl-10 dark:text-white" x-show="open">
                    <x-nav-link href="{{ route('pages.list') }}" :active="request()->routeIs('pages.list')">
                        {{ __('Pages') }}
                    </x-nav-link>
                </li>
                <li class="pl-10" x-show="open">
                    <x-nav-link href="{{ route('pages.create') }}" :active="request()->routeIs('pages.create')">
                        {{ __('Create') }}
                    </x-nav-link>
                </li>
            </ul>
            <ul class="mb-6 flex flex-col gap-1.5 dark:text-white" x-data="{ open: {{ request()->routeIs('articles.list') || request()->routeIs('articles.create') ? 'true' : 'false' }} }">
                <button x-on:click="open = ! open" class="flex items-center gap-2.5 group relative rounded-sm px-4 py-2 font-medium duration-300 ease-in-out dark:hover:bg-meta-4">
                    <x-icons.book-open />
                    <span>{{ __('Articles') }}</span>  <!-- Wrap text in span for styling -->
                    <x-icons.arrow-down />
                </button>

                <li class="pl-10 dark:text-white" x-show="open">
                    <x-nav-link href="{{ route('articles.list') }}" :active="request()->routeIs('articles.list')">
                        {{ __('Articles') }}
                    </x-nav-link>
                </li>
                <li class="pl-10" x-show="open">
                    <x-nav-link href="{{ route('articles.create') }}" :active="request()->routeIs('articles.create')">
                        {{ __('Create') }}
                    </x-nav-link>
                </li>
            </ul>
            <ul class="mb-6 flex flex-col gap-1.5 dark:text-white" x-data="{ open: {{ request()->routeIs('home.list') || request()->routeIs('home.create') || request()->routeIs('home.update') ? 'true' : 'false' }} }">
                <button x-on:click="open = ! open" class="flex items-center gap-2.5 group relative rounded-sm px-4 py-2 font-medium duration-300 ease-in-out dark:hover:bg-meta-4">
                    <x-icons.landingpage />
                    <span>{{ __('Home') }}</span>
                    <x-icons.arrow-down />
                </button>

                <li class="pl-10 dark:text-white" x-show="open">
                    <x-nav-link href="{{ route('home.list') }}" :active="request()->routeIs('home.list')">
                        {{ __('Home') }}
                    </x-nav-link>
                </li>
                <li class="pl-10" x-show="open">
                    <x-nav-link href="{{ route('home.create') }}" :active="request()->routeIs('home.create')">
                        {{ __('Create') }}
                    </x-nav-link>
                </li>
            </ul>
            <ul class="mb-6 flex flex-col gap-1.5 dark:text-white" x-data="{ open: {{ request()->routeIs('events.list') || request()->routeIs('event.create') ? 'true' : 'false' }} }">
                <button x-on:click="open = ! open" class="flex items-center gap-2.5 group relative rounded-sm px-4 py-2 font-medium duration-300 ease-in-out dark:hover:bg-meta-4">
                    <x-icons.newspaper />
                    <span>{{ __('Events') }}</span>  <!-- Wrap text in span for styling -->
                    <x-icons.arrow-down />
                </button>

                <li class="pl-10 dark:text-white" x-show="open">
                    <x-nav-link href="{{ route('events.list') }}" :active="request()->routeIs('events.list')">
                        {{ __('Events') }}
                    </x-nav-link>
                </li>
                <li class="pl-10" x-show="open">
                    <x-nav-link href="{{ route('events.create') }}" :active="request()->routeIs('events.create')">
                        {{ __('Create') }}
                    </x-nav-link>
                </li>
            </ul>
            <ul class="mb-6 flex flex-col gap-1.5 dark:text-white" x-data="{ open: {{ request()->routeIs('reviews.list') || request()->routeIs('reviews.create') ? 'true' : 'false' }} }">
                <button x-on:click="open = ! open" class="flex items-center gap-2.5 group relative rounded-sm px-4 py-2 font-medium duration-300 ease-in-out dark:hover:bg-meta-4">
                    <x-icons.review />
                    <span>{{ __('Reviews') }}</span>  <!-- Wrap text in span for styling -->
                    <x-icons.arrow-down />
                </button>
                <li class="pl-10" x-show="open">
                    <x-nav-link href="{{ route('reviews.list') }}" :active="request()->routeIs('reviews.list')">
                        {{ __('Reviews') }}
                    </x-nav-link>
                </li>
                <li class="pl-10" x-show="open">
                    <x-nav-link href="{{ route('reviews.create') }}" :active="request()->routeIs('reviews.create')">
                        {{ __('Create Review') }}
                    </x-nav-link>
                </li>
            </ul>
            <ul class="mb-6 flex flex-col gap-1.5 dark:text-white" x-data="{ open: {{ request()->routeIs('users') || request()->routeIs('profile.show') ? 'true' : 'false' }} }">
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
                    <x-nav-link href="{{ route('profile.show') }}" :active="request()->routeIs('profile.show')">
                        {{ __('Profile') }}
                    </x-nav-link>
                </li>
            </ul>
            <ul class="mb-6 flex flex-col gap-1.5 dark:text-white">
                <li class="flex flex-row pl-4">
                    <x-icons.book-open />
                    <x-nav-link href="{{ route('menus') }}" :active="request()->routeIs('menus')">
                        {{ __('Menu') }}
                    </x-nav-link>
                </li>
            </ul>
            <ul class="mb-6 flex flex-col gap-1.5 dark:text-white" x-data="{ open: {{ request()->routeIs('settings.performance') || request()->routeIs('readme') ? 'true' : 'false' }} }">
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
                <li class="pl-10" x-show="open">
                    <x-nav-link href="{{ route('readme') }}" :active="request()->routeIs('readme')">
                        {{ __('Readme') }}
                    </x-nav-link>
                </li>
            </ul>
        @endif
        <div class="my-6 border-t border-gray-300 dark:border-gray-700"></div>
        @if(\Illuminate\Support\Facades\Auth::user()->isUser())
            <ul class="mb-6 flex flex-col gap-1.5 dark:text-white" x-data="{ open: {{ request()->routeIs('events.lives') || request()->routeIs('events.subscribed') ? 'true' : 'false' }} }">
                <button x-on:click="open = ! open" class="flex items-center gap-2.5 group relative rounded-sm px-4 py-2 font-medium duration-300 ease-in-out dark:hover:bg-meta-4">
                    <x-icons.newspaper />
                    <span>{{ __('Events') }}</span>  <!-- Wrap text in span for styling -->
                    <x-icons.arrow-down />
                </button>
                <li class="pl-10" x-show="open">
                    <x-nav-link href="{{ route('events.lives') }}" :active="request()->routeIs('events.lives')">
                        {{ __('Live Events') }}
                    </x-nav-link>
                </li>
                <li class="pl-10" x-show="open">
                    <x-nav-link href="{{ route('events.subscribed') }}" :active="request()->routeIs('events.subscribed')">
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
                    <x-nav-link href="{{ route('profile.show') }}" :active="request()->routeIs('profile.show')">
                        {{ __('Profile') }}
                    </x-nav-link>
                </li>
            </ul>
        @endif
    </nav>
</aside>
