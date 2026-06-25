@props([
    'for',
    'label',
    'error' => null,
])

<div class="space-y-2">
    <label for="{{ $for }}" class="block text-sm font-semibold text-gray-900 dark:text-gray-100">
        {{ $label }}
    </label>

    {{ $slot }}

    @if($error)
        <x-input-error :for="$error" class="mt-1" />
    @endif
</div>
