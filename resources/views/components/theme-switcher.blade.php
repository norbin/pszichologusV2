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
    class="fi-theme-switcher"
>
    <button
        type="button"
        aria-label="{{ __('Light') }}"
        x-on:click="theme = 'light'"
        x-bind:class="{ 'fi-active': theme === 'light' }"
        class="fi-theme-switcher-btn"
    >
        {{
            \Filament\Support\generate_icon_html(
                \Filament\Support\Icons\Heroicon::Sun,
                alias: \Filament\View\PanelsIconAlias::THEME_SWITCHER_LIGHT_BUTTON,
            )
        }}
    </button>

    <button
        type="button"
        aria-label="{{ __('Dark') }}"
        x-on:click="theme = 'dark'"
        x-bind:class="{ 'fi-active': theme === 'dark' }"
        class="fi-theme-switcher-btn"
    >
        {{
            \Filament\Support\generate_icon_html(
                \Filament\Support\Icons\Heroicon::Moon,
                alias: \Filament\View\PanelsIconAlias::THEME_SWITCHER_DARK_BUTTON,
            )
        }}
    </button>

    <button
        type="button"
        aria-label="{{ __('System') }}"
        x-on:click="theme = 'system'"
        x-bind:class="{ 'fi-active': theme === 'system' }"
        class="fi-theme-switcher-btn"
    >
        {{
            \Filament\Support\generate_icon_html(
                \Filament\Support\Icons\Heroicon::ComputerDesktop,
                alias: \Filament\View\PanelsIconAlias::THEME_SWITCHER_SYSTEM_BUTTON,
            )
        }}
    </button>
</div>
