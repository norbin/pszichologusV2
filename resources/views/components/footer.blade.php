<footer class="mt-6 flex items-center justify-between p-6 sm:p-4 md:p-6 bg-white dark:bg-gray-800/50 dark:bg-gradient-to-bl from-gray-700/50 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 rounded-lg shadow-2xl shadow-gray-500/20 dark:shadow-none transition-all duration-250 focus:outline focus:outline-2 focus:outline-red-500">
    <div class="scale-100 p-6 sm:p-4 md:p-6">
        <x-nav-link href="{{ route('terms-and-conditions') }}" :active="request()->routeIs('policy.show')">
            {{ __('Terms and Conditions') }}
        </x-nav-link>
        <x-nav-link href="{{ route('policy') }}" :active="request()->routeIs('policy.show')">
            {{ __('Privacy Policy') }}
        </x-nav-link>
        <x-nav-link href="{{ route('contact') }}" :active="request()->routeIs('contact')">
            {{ __('Contact') }}
        </x-nav-link>
    </div>
</footer>
