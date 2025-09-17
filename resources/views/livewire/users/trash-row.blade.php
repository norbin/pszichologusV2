<tr class="border-b dark:border-gray-700">
    <td class="px-4 py-3 text-center">
        {{ $user->name }}
    </td>
    <td class="px-4 py-3 text-center">
        {{ $user->email }}
    </td>
    <td class="px-4 py-3 text-center">
        {{ $user->deleted_at }}
    </td>
    <td class="px-4 py-3 text-center">
        <x-button class="ml-3.5" wire:click="restore" wire:confirm="{{ __('Are you sure you want to restore deleted user?') }}">{{ __('Restore') }}</x-button>
    </td>
</tr>
