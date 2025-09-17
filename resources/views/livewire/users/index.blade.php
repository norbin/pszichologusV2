<div class="dark:bg-gray-800 dark:text-white">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight dark:text-white">
            {{ __('Users') }}
        </h2>
    </x-slot>
    <table class="w-full text-gray-500 dark:text-white">
        <thead class="border-gray-200 dark:border-gray-700 bg-gray-200 dark:bg-gray-700">
            <tr class="border-b dark:border-gray-700">
                <th class="px-4 py-3 text-center">
                    <span>{{__('Name')}}</span>
                </th>
                <th class="px-4 py-3 text-center">
                    <span>{{__('Email')}}</span>
                </th>
                <th class="px-4 py-3 text-center">
                    <span>{{__('Role')}}</span>
                </th>
                <th class="px-4 py-3 text-center">
                    <span>{{__('Soft Delete')}}</span>
                </th>
            </tr>
        </thead>
        @foreach($users as $user)
            <livewire:users.row :user="$user" :key="$user->id" />
        @endforeach
    </table>
    <div class="my-16 border-t border-gray-300 dark:border-gray-700"></div>
    <table class="w-full mt-6 text-gray-800 dark:text-white">
        <thead class="border-gray-200 dark:border-gray-700 bg-gray-200 dark:bg-gray-700">
            <tr class="border-b dark:border-gray-700">
                <th scope="row" class="px-4 py-3 text-center">
                    <span>{{__('Name')}}</span>
                </th>
                <th scope="row" class="px-4 py-3 text-center font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    <span>{{__('Email')}}</span>
                </th>
                <th scope="row" class="px-4 py-3 text-center">
                    <span>{{__('Deleted at')}}</span>
                </th>
                <th scope="row" class="px-4 py-3 text-center">
                    <span>{{__('Restore')}}</span>
                </th>
            </tr>
        </thead>
        @foreach($trashedUsers as $user)
            <livewire:users.trash_row :user="$user" :key="$user->id" />
        @endforeach
    </table>
</div>

