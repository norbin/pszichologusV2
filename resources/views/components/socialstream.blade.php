@php($providers = app(\App\Service\OAuthProviderService::class)->enabledProviders())

<div class="mt-6 mb-2 space-y-6">
    @if ($providers->isNotEmpty())
        <div class="relative flex items-center">
            <div class="flex-grow border-t border-gray-400 dark:border-gray-500"></div>
            <span class="flex-shrink px-6 text-gray-400 dark:text-gray-500">
                {{ config('oauth.prompt', 'Or login via') }}
            </span>
            <div class="flex-grow border-t border-gray-400 dark:border-gray-500"></div>
        </div>
    @endif

    <x-input-error :for="'oauth'" class="text-center" />

    <div class="grid gap-4">
        @foreach ($providers as $provider)
            <a class="flex w-full items-center justify-center gap-2 rounded-lg border border-gray-400 py-2.5 text-sm shadow-sm transition duration-200 hover:shadow-md"
               href="{{ route('oauth.redirect', $provider['id']) }}">
                <x-socialstream-icons.provider-icon :provider="$provider['id']" class="h-6 w-6" />
                <span class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ $provider['buttonLabel'] }}</span>
            </a>
        @endforeach
    </div>
</div>
