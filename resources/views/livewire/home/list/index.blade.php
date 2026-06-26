<div class="overflow-x-auto overflow-hidden rounded-lg shadow-lg">
    <table class="w-full border-collapse border border-gray-200 dark:border-gray-700">
        @if (session('message'))
            <x-flash-message type="{{ session('message-type', 'success') }}" />
        @endif
        <thead class="bg-gray-200 dark:bg-gray-700">
        <tr class="border-b dark:border-gray-700">
            <th class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                {{__('Title')}}
            </th>
            <th class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                {{__('URL')}}
            </th>
            <th class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                {{__('Image')}}
            </th>
            <th class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                {{__('Edit')}}
            </th>
            <th class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                {{__('Delete')}}
            </th>
        </tr>
        </thead>
        <tbody>
        @foreach($homes as $home)
            <livewire:home.list.row :home="$home" :key="$home->id" />
        @endforeach
        </tbody>
    </table>
    {{ $homes->links() }}
</div>
