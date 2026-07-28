<div class="ms-3">
    <x-dropdown align="right" width="48">
        <x-slot name="trigger">
            <button
                type="button"
                class="inline-flex items-center justify-center rounded-md p-2 text-gray-500 transition hover:bg-gray-100 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200 dark:focus:ring-offset-gray-800"
                aria-label="{{ __('Menu') }}"
            >
                <x-icons.bars3 />
            </button>
        </x-slot>

        <x-slot name="content">
            @guest
                <x-dropdown-link href="{{ filament()->getPanel('account')->getLoginUrl() }}">
                    <span class="flex items-center gap-3">
                        <x-icons.link-arrow />
                        <span>{{ __('Login') }}</span>
                    </span>
                </x-dropdown-link>
                <x-dropdown-link href="{{ filament()->getPanel('account')->getRegistrationUrl() }}">
                    <span class="flex items-center gap-3">
                        <x-icons.users />
                        <span>{{ __('Register') }}</span>
                    </span>
                </x-dropdown-link>
                <div class="border-t border-gray-200 dark:border-gray-600"></div>
            @endguest

            <div class="px-2 py-2">
                <x-theme-switcher />
            </div>
        </x-slot>
    </x-dropdown>
</div>
