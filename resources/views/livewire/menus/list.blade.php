<div class="dark:bg-gray-800 dark:text-white">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight dark:text-white">
            {{ __('Menus') }}
        </h2>
    </x-slot>
    @if (session('message'))
        <x-flash-message type="{{ session('message-type', 'success') }}" />
    @endif
    <form wire:submit.prevent="save">
        <label for="menus" class="block text-sm font-medium text-gray-900 dark:bg-gray-800 dark:text-white">{{ __('Add Menu Item') }}</label>
        <div class="flex flex-row">
            <select id="menus" wire:model="form.uri" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm-text dark:bg-gray-900">
                <option value="">Select a menu</option> <!-- Default option -->
                @foreach($routes as $route)
                    <option value="{{ $route['uri'] }}">{{ $route['uri'] }} - {{ $route['name'] }}</option>
                @endforeach
            </select>
            <x-button class="ml-3.5" type="submit">{{ __('Add') }}</x-button>
        </div>
        <x-input-error for="form.uri"/> <!-- Adjusted to match the selected property -->
    </form>
    <table class="w-full mt-6 text-gray-500 leading-relaxed dark:text-white">
                <tr class="border-b dark:border-gray-700">
                    <th class="px-4 py-3 text-center">
                        <span>Menu Name</span>
                    </th>
                    <th scope="row" class="px-4 py-3 text-center font-medium text-gray-900 whitespace-nowrap dark:text-white">
                        <span>Order Id</span>
                    </th>
                    <th class="px-4 py-3 text-center">
                        <span>Delete Menu item</span>
                    </th>
                </tr>
                @foreach($menus as $menu)
                    <livewire:menus.row :menu="$menu" :key="$menu->id" />
                @endforeach
            </table>
</div>
