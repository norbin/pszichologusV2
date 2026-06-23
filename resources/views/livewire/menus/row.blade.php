<tr class="border-b dark:border-gray-700">
    <td class="px-4 py-3 text-center">
        <div class="space-y-2">
            <x-input wire:model="form.name" class="w-full" />
            <x-input-error for="form.name" />
        </div>
    </td>
    <td class="px-4 py-3 text-center">
        <div class="space-y-2">
            <x-input wire:model="form.order_id" class="w-full" />
            <x-input-error for="form.order_id" />
        </div>
    </td>
    <td class="px-4 py-3 text-center">
        <div class="flex items-center justify-center gap-3">
            <x-button type="button" wire:click="updateOrder">
                {{ __('Update') }}
            </x-button>

            <button type="button" class="inline-flex" wire:click="delete" wire:confirm="{{ __('Are you sure you want to delete menu item?') }}" aria-label="{{ __('Delete menu item') }}">
                <x-icons.trash />
            </button>
        </div>
    </td>
</tr>
