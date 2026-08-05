@php
    $pageComponent = static::isSimple() ? 'filament-panels::page.simple' : 'filament-panels::page';
    $user = $this->getUser();
@endphp
<x-dynamic-component :component="$pageComponent">
    <div class="mx-auto max-w-7xl py-10 sm:px-6 lg:px-8">
        <section class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
            <div class="grid gap-px bg-gray-200 dark:bg-gray-700 md:grid-cols-2">
                <div class="bg-gray-50 px-4 py-6 dark:bg-gray-900 sm:px-6 sm:py-8">
                    <div class="flex flex-col items-center gap-4 text-center sm:flex-row sm:text-left md:flex-col md:text-center lg:flex-row lg:text-left">
                        <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="h-24 w-24 rounded-full object-cover ring-4 ring-white dark:ring-gray-800">
<h1>Na itt vagyok</h1>
                        <div class="min-w-0">
                            <h1 class="truncate text-2xl font-semibold text-gray-900 dark:text-gray-100">{{ $user->name }}</h1>
                            <p class="mt-1 break-all text-sm text-gray-600 dark:text-gray-400">{{ $user->email }}</p>

                            <div class="mt-3 flex flex-wrap justify-center gap-2 sm:justify-start md:justify-center lg:justify-start">
                                <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                    {{ $roleName ?? __('No role assigned') }}
                                </span>

                                @if ($user->hasVerifiedEmail())
                                    <span class="inline-flex items-center rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700 ring-1 ring-inset ring-green-600/20 dark:bg-green-400/10 dark:text-green-400">
                                        {{ __('Verified') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-600/20 dark:bg-amber-400/10 dark:text-amber-400">
                                        {{ __('Not verified') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <dl class="mt-6 grid gap-4 sm:grid-cols-2 md:grid-cols-1 lg:grid-cols-2">
                        <div class="rounded-lg bg-white p-4 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-800 dark:ring-white/10">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ __('Account role') }}</dt>
                            <dd class="mt-2 text-sm font-medium capitalize text-gray-950 dark:text-white">{{ $roleName ?? __('No role assigned') }}</dd>
                        </div>

                        <div class="rounded-lg bg-white p-4 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-800 dark:ring-white/10">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ __('Member since') }}</dt>
                            <dd class="mt-2 text-sm font-medium text-gray-950 dark:text-white">{{ $user->created_at?->translatedFormat('Y. F j.') }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="bg-white px-4 py-6 dark:bg-gray-800 sm:px-6 sm:py-8">
                    <div class="md:grid md:grid-cols-3 md:gap-6">
                        <x-section-title>
                            <x-slot name="title">{{ __('Profile Information') }}</x-slot>
                            <x-slot name="description">{{ __('Update your account profile information and email address.') }}</x-slot>
                        </x-section-title>

                        <div class="mt-5 md:mt-0 md:col-span-2">
                            <div class="overflow-hidden shadow-sm sm:rounded-md">
                                <div class="bg-white px-4 py-5 dark:bg-gray-800 sm:p-6">
                                    <div class="grid grid-cols-6 gap-6">
                                        {{ $this->content }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-dynamic-component>
