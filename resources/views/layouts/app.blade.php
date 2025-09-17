<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
    </head>
    <body class="font-sans antialiased">
        <x-banner />

        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            @livewire('navigation-menu')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white dark:bg-gray-800 shadow dark:text-white">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 dark:text-white">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <div class="py-12 dark:bg-gray-800">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 dark:bg-gray-800">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg dark:bg-gray-800">
                        <div class=" dark:bg-gray-800">
                            <div class=" dark:bg-gray-800">
                                <div
                                    x-data="{ isMenuOpen: true }"
                                    class="relative flex dark:bg-gray-900"
                                >
                                    <x-dashboard-menus />

                                    <!-- Toggle Button (Visible when menu is hidden) -->
                                    <button
                                        x-show="!isMenuOpen"
                                        x-on:click="isMenuOpen = true"
                                        class="absolute top-4 right-4 z-50 p-2 rounded-md bg-gray-100 text-gray-700 shadow-lg dark:bg-gray-800 dark:text-white"
                                    >
                                        <x-icons.bars4 />
                                    </button>
                                    <main class="flex-1 overflow-hidden p-6 bg-white dark:bg-gray-800">
                                        <div class="w-full bg-white border-b border-gray-200 dark:bg-gray-800 dark:text-white">
                                            {{ $slot }}
                                        </div>
                                    </main>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <x-footer />
        </div>
        @stack('modals')
        @stack('trix-script')
        @stack('flatpickr')
        @livewireScripts
    </body>
</html>
