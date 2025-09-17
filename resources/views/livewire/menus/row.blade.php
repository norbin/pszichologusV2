<tr class="border-b dark:border-gray-700">
    <form wire:submit="updateOrder">
        <td class="px-4 py-3 text-center">
            <x-input-error for="form.name" class="mt-2" />
            <x-input class="" wire:model="form.name" />
        </td>
        <td class="px-4 py-3 text-center">
            <x-input class="" wire:model="form.order_id" />
            <x-button type="submit">{{ __('Update') }}</x-button>
        </td>
        <td class="px-4 py-3 text-center">
            <div class="flex justify-center" wire:click="delete" wire:confirm="{{ __('Are you sure you want to delete menu item?') }}">
                <x-icons.trash />
            </div>
        </td>
    </form>
</tr>
