<div class="dark:bg-gray-800 dark:text-white">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight dark:text-white">
            {{ __('Update Home Content') }}
        </h2>
    </x-slot>

    <form wire:submit.prevent="update">
        <div>
            <x-label for="title" value="{{ __('Title') }}" class="py-3" />
            <x-input class="w-full" id="title" type="text" wire:model="form.title" required autocomplete="title" />
            <x-input-error for="form.title" class="mt-2" />
        </div>

        <div>
            <x-label for="description" value="{{ __('Description') }}" class="py-3" />
            <x-textarea id="description" wire:model="form.description" required />
            <x-input-error for="form.description" class="mt-2" />
        </div>

        <div>
            <x-label for="url" value="{{ __('URL') }}" class="py-3" />
            <x-input class="w-full" id="url" type="url" wire:model="form.url" autocomplete="url" />
            <x-input-error for="form.url" class="mt-2" />
        </div>

        <div>
            <x-label for="image" value="{{ __('Image') }}" class="py-3" />
            <x-input class="w-full" id="image" type="text" wire:model="form.image" autocomplete="off" placeholder="https://example.com/image.jpg" />
            <x-input-error for="form.image" class="mt-2" />
        </div>

        <div class="pt-5">
            <x-button>
                <div wire:loading class="pr-1">
                    <x-icons.spin />
                </div>
                {{ __('Update') }}
            </x-button>
        </div>
    </form>
</div>
