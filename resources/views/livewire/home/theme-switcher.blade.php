<div
    x-data="{
        theme: localStorage.getItem('theme') || 'system',
        systemTheme: window.matchMedia('(prefers-color-scheme: dark)'),

        init() {
            this.applyTheme()

            this.systemTheme.addEventListener('change', () => {
                if (this.theme === 'system') {
                    this.applyTheme()
                }
            })

            this.$watch('theme', (theme) => {
                localStorage.setItem('theme', theme)

                this.applyTheme()
                this.$dispatch('theme-changed', theme)
            })
        },

        applyTheme() {
            const isDark =
                this.theme === 'dark'
                || (
                    this.theme === 'system'
                    && this.systemTheme.matches
                )

            document.documentElement.classList.toggle('dark', isDark)
        },
    }"
    class="inline-flex items-center gap-1 rounded-md border border-gray-200 bg-white p-1 shadow-sm dark:border-gray-700 dark:bg-gray-800"
>
    <button
        type="button"
        aria-label="{{ __('Light') }}"
        x-bind:aria-pressed="theme === 'light'"
        x-on:click="theme = 'light'"
        x-bind:class="theme === 'light'
            ? 'bg-teal-600 text-white shadow-sm'
            : 'text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200'"
        class="inline-flex h-9 items-center gap-2 rounded px-2 text-sm font-medium transition"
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
        aria-label="{{ __('Dark') }}"
        x-bind:aria-pressed="theme === 'dark'"
        x-on:click="theme = 'dark'"
        x-bind:class="theme === 'dark'
            ? 'bg-teal-600 text-white shadow-sm'
            : 'text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200'"
        class="inline-flex h-9 items-center gap-2 rounded px-2 text-sm font-medium transition"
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
        aria-label="{{ __('System') }}"
        x-bind:aria-pressed="theme === 'system'"
        x-on:click="theme = 'system'"
        x-bind:class="theme === 'system'
            ? 'bg-teal-600 text-white shadow-sm'
            : 'text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200'"
        class="inline-flex h-9 items-center gap-2 rounded px-2 text-sm font-medium transition"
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
