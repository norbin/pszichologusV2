<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                    <x-application-mark class="block h-9 w-auto" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @if(\Illuminate\Support\Facades\Auth::check() && Auth::user()->isAdmin())
                        <x-nav-link href="{{ route('filament.admin.pages.dashboard') }}" :active="request()->routeIs('filament.admin.pages.dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                    @endif
                        @foreach ($navigationMenus as $menu)
                            <x-nav-link
                                href="{{ url($menu->uri) }}"
                                :active="request()->is(ltrim($menu->uri, '/'))"
                            >
                                @if (filled($menu->icon))
                                    <x-dynamic-component
                                        :component="'icons.' . $menu->icon"
                                        class="mr-2 inline-block h-5 w-5"
                                    />
                                @endif

                                {{ $menu->name }}
                            </x-nav-link>
                        @endforeach
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @if(\Illuminate\Support\Facades\Auth::check())
                    <!-- Settings Dropdown -->
                    <div class="ms-3 relative">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-gray-300 transition">
                                    <img class="h-8 w-8 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <!-- Account Management -->
                                <div class="block px-4 py-2 text-xs text-gray-400">
                                    {{ __('Manage Account') }}
                                </div>

                                <x-dropdown-link href="{{ filament()->getPanel('account')->getProfileUrl() }}">
                                    {{ __('Profile') }}
                                </x-dropdown-link>

                                <div class="py-2" data-testid="desktop-navigation-theme-switcher">
                                    <livewire:home.theme-switcher />
                                </div>

                                <div class="border-t border-gray-200 dark:border-gray-600"></div>

                                <!-- Authentication -->
                                <form method="POST" action="{{ filament()->getPanel('account')->getLogoutUrl() }}" x-data>
                                    @csrf

                                    <x-dropdown-link href="{{ filament()->getPanel('account')->getLogoutUrl() }}"
                                             @click.prevent="$root.submit();">
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                @else
                    <div class="flex items-center gap-4">
                        <div data-testid="desktop-navigation-theme-switcher">
                            <livewire:home.theme-switcher />
                        </div>

                        <x-nav-link href="{{ filament()->getPanel('account')->getLoginUrl() }}" :active="request()->routeIs('filament.account.auth.login')">
                            {{ __('Login') }}
                        </x-nav-link>

                        <x-nav-link href="{{ filament()->getPanel('account')->getRegistrationUrl() }}" :active="request()->routeIs('filament.account.auth.register')">
                            {{ __('Register') }}
                        </x-nav-link>
                    </div>
                @endif


            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @if(\Illuminate\Support\Facades\Auth::check())
                <x-responsive-nav-link href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
            @endif
            @foreach($navigationMenus as $menu)
                <x-responsive-nav-link href="{{ url($menu->uri) }}" :active="request()->is(ltrim($menu->uri, '/'))">
                    {{ $menu->name }}
                </x-responsive-nav-link>
            @endforeach
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
            <div class="flex items-center px-4">
                @if(\Illuminate\Support\Facades\Auth::check())
                    <div class="shrink-0 me-3">
                        <img class="h-10 w-10 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                    </div>

                    <div>
                        <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                        <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                    </div>
                @endif
            </div>

            <div class="mt-3 space-y-1">
                @if(\Illuminate\Support\Facades\Auth::check())
                    <!-- Account Management -->
                    <x-responsive-nav-link href="{{ filament()->getPanel('account')->getProfileUrl() }}" :active="request()->routeIs('filament.account.auth.profile')">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <div class="px-4 py-2" data-testid="mobile-navigation-theme-switcher">
                        <livewire:home.theme-switcher />
                    </div>

                    <!-- Authentication -->
                    <form method="POST" action="{{ filament()->getPanel('account')->getLogoutUrl() }}" x-data>
                        @csrf

                        <x-responsive-nav-link href="{{ filament()->getPanel('account')->getLogoutUrl() }}"
                                       @click.prevent="$root.submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>

                @else
                    <div class="px-4 py-2" data-testid="mobile-navigation-theme-switcher">
                        <livewire:home.theme-switcher />
                    </div>

                    <x-responsive-nav-link href="{{ filament()->getPanel('account')->getLoginUrl() }}" :active="request()->routeIs('filament.account.auth.login')">
                        {{ __('Login') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link href="{{ filament()->getPanel('account')->getRegistrationUrl() }}" :active="request()->routeIs('filament.account.auth.register')">
                        {{ __('Register') }}
                    </x-responsive-nav-link>
                @endif
            </div>
        </div>
    </div>
</nav>
