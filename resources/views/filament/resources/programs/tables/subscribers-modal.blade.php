<div class="space-y-3">
    @forelse ($subscribers as $subscriber)
        <div class="rounded-lg border border-gray-200 p-3 dark:border-gray-700">
            <div class="text-sm font-medium text-gray-950 dark:text-white">
                {{ $subscriber->name }}
            </div>
            <div class="text-sm text-gray-500 dark:text-gray-400">
                {{ $subscriber->email }}
            </div>
        </div>
    @empty
        <p class="text-sm text-gray-500 dark:text-gray-400">
            {{ __('No subscribers yet.') }}
        </p>
    @endforelse
</div>
