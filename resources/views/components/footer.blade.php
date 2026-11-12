<footer class="mt-6 bg-white p-6 shadow-2xl shadow-gray-500/20 transition-all duration-250 focus:outline focus:outline-2 focus:outline-red-500 dark:bg-gray-800/50 dark:bg-gradient-to-bl dark:from-gray-700/50 dark:via-transparent dark:shadow-none dark:ring-1 dark:ring-inset dark:ring-white/5 sm:p-4 md:p-6">
    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-6 text-center md:flex-row md:text-left">
        <x-nav-link href="{{ route('terms-and-conditions') }}" :active="request()->routeIs('terms-and-conditions')">
            {{ __('Terms and Conditions') }}
        </x-nav-link>

        <section class="flex flex-col items-center gap-4 md:flex-row md:gap-6">
            <h2 class="text-xl font-light text-gray-900 dark:text-white md:text-2xl">
                <a href="tel:+36706179465" class="font-semibold text-teal-700 hover:text-teal-900 dark:text-teal-300 dark:hover:text-teal-100">06 70 617 9465</a>
            </h2>
        </section>
    </div>
</footer>
