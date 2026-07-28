@once
    <script>
    window.setDarkClass = () => {
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark')
        } else {
            document.documentElement.classList.remove('dark')
        }
    }

    window.setDarkClass()

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', window.setDarkClass)
    </script>
@endonce

<div
    class="flex items-center gap-1 px-2 py-1"
    x-data="{
        theme: localStorage.theme,
        darkMode() {
            this.theme = 'dark'
            localStorage.theme = 'dark'
            window.setDarkClass()
        },
        lightMode() {
            this.theme = 'light'
            localStorage.theme = 'light'
            window.setDarkClass()
        },
        systemMode() {
            this.theme = undefined
            localStorage.removeItem('theme')
            window.setDarkClass()
        },
        init() {
            window.setDarkClass();
        }
    }"
    x-init="init()"
>
    <button
        type="button"
        class="flex items-center gap-2 rounded px-2 py-1 text-sm transition hover:bg-gray-100 dark:hover:bg-gray-700"
        :class="theme === 'light' ? 'text-gray-900 dark:text-gray-100' : 'text-gray-500 dark:text-gray-400'"
        @click="lightMode()"
    >
        {{
            \Filament\Support\generate_icon_html(
                \Filament\Support\Icons\Heroicon::Sun,
                alias: \Filament\View\PanelsIconAlias::THEME_SWITCHER_LIGHT_BUTTON,
            )
        }}
        <span>{{ __('Light') }}</span>
    </button>
    <button
        type="button"
        class="flex items-center gap-2 rounded px-2 py-1 text-sm transition hover:bg-gray-100 dark:hover:bg-gray-700"
        :class="theme === 'dark' ? 'text-gray-900 dark:text-gray-100' : 'text-gray-500 dark:text-gray-400'"
        @click="darkMode()"
    >
        {{
            \Filament\Support\generate_icon_html(
                \Filament\Support\Icons\Heroicon::Moon,
                alias: \Filament\View\PanelsIconAlias::THEME_SWITCHER_DARK_BUTTON,
            )
        }}
        <span>{{ __('Dark') }}</span>
    </button>
    <button
        type="button"
        class="flex items-center gap-2 rounded px-2 py-1 text-sm transition hover:bg-gray-100 dark:hover:bg-gray-700"
        :class="theme === undefined ? 'text-gray-900 dark:text-gray-100' : 'text-gray-500 dark:text-gray-400'"
        @click="systemMode()"
    >
        {{
            \Filament\Support\generate_icon_html(
                \Filament\Support\Icons\Heroicon::ComputerDesktop,
                alias: \Filament\View\PanelsIconAlias::THEME_SWITCHER_SYSTEM_BUTTON,
            )
        }}
        <span>{{ __('System') }}</span>
    </button>
</div>
