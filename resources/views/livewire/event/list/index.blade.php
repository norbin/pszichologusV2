<div class="overflow-x-auto overflow-hidden rounded-lg shadow-lg">
    <table class="w-full border-collapse border border-gray-200 dark:border-gray-700">
    @if (session('message'))
            <x-flash-message type="{{ session('message-type', 'success') }}" />
        @endif
        <thead class="border-gray-200 dark:border-gray-700 bg-gray-200 dark:bg-gray-700">
        <tr class="border-b dark:border-gray-700">
            <th class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                {{__('Title')}}
            </th>
            <th>
                {{__('Date')}}
            </th>
            <th class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                {{ __('Subscribers') }}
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
        @foreach($events as $event)
            <livewire:event.list.row :event="$event" :key="$event->id" />
        @endforeach
        </tbody>
    </table>
    {{ $events->links() }}
</div>

