<tr class="border-b dark:border-gray-700">
    <td class="px-4 py-3 text-center">
        {{ $user->name }}
    </td>
    <td class="px-4 py-3 text-center">
        {{ $user->email }}
    </td>
    <td class="px-4 py-3 text-center">
        <form wire:submit.prevent="update({{ $user->id }})">
            <div class="flex flex-row">
                <select id="menus" wire:model="form.role" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm-text dark:bg-gray-900">
                    <option value="">{{ $user->primaryRole()?->name ?? __('No role') }}</option>
                    @foreach($roles->filter(fn($role) => $role->id !== $user->primaryRole()?->id) as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
                <x-input-error for="form.role"/>
                <x-button class="ml-3.5" type="submit">{{ __('Update') }}</x-button>
            </div>
        </form>
    </td>
    <td class="px-4 py-3 text-center">
        <div class="flex justify-center" wire:click="delete" wire:confirm="{{ __('Are you sure you want to delete user?') }}">
            <x-icons.trash />
        </div>
    </td>
</tr>
