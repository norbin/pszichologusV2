<div class="space-y-6 dark:bg-gray-800 dark:text-white">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight dark:text-white">
            {{ __('Menus') }}
        </h2>
    </x-slot>

    @if (session('message'))
        <x-flash-message type="{{ session('message-type', 'success') }}" />
    @endif

    <form wire:submit.prevent="save" class="space-y-2">
        <x-label for="menus" value="{{ __('Add Menu Item') }}" />

        <div class="flex flex-col gap-3 sm:flex-row">
            <select id="menus" wire:model="form.uri" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm-text dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                <option value="">{{ __('Select a menu') }}</option>

                @foreach($routes as $route)
                    <option value="{{ $route['uri'] }}">{{ $route['uri'] }} - {{ $route['name'] }}</option>
                @endforeach
            </select>

            <x-button type="submit" class="justify-center sm:w-auto">
                {{ __('Add') }}
            </x-button>
        </div>

        <x-input-error for="form.uri" />
    </form>

    <div class="overflow-x-auto overflow-hidden rounded-lg shadow-lg">
        <table class="w-full border-collapse border border-gray-200 text-gray-500 dark:border-gray-700 dark:text-white">
            <thead class="bg-gray-200 dark:bg-gray-700">
                <tr class="border-b dark:border-gray-700">
                    <th class="px-4 py-3 text-center font-medium text-gray-900 dark:text-white">
                        {{ __('Menu Name') }}
                    </th>
                    <th class="px-4 py-3 text-center font-medium text-gray-900 dark:text-white">
                        {{ __('Order Id') }}
                    </th>
                    <th class="px-4 py-3 text-center font-medium text-gray-900 dark:text-white">
                        {{ __('Actions') }}
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($menus as $menu)
                    <livewire:menus.row :menu="$menu" :key="'menu-row-'.$menu->id" />
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-6 text-center text-gray-500 dark:text-gray-300">
                            {{ __('No menu items have been added yet.') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
