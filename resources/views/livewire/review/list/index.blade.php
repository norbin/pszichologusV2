<div class="overflow-x-auto overflow-hidden rounded-lg shadow-lg">
    <table class="w-full border-collapse border border-gray-200 dark:border-gray-700">
        @if (session('message'))
            <x-flash-message type="{{ session('message-type', 'success') }}" />
        @endif
        <thead class="border-gray-200 dark:border-gray-700 bg-gray-200 dark:bg-gray-700">
        <tr class="border-b dark:border-gray-700">
            <th class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                {{__('User')}}
            </th>
            <th class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                {{__('Anonymous Name')}}
            </th>
            <th class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                {{__('Content')}}
            </th>
            <th class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                {{__('Rating')}}
            </th>
            <th class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                {{__('Delete')}}
            </th>
        </tr>
        </thead>
        <tbody>
        @foreach($reviews as $review)
            <livewire:review.list.row :review="$review" :key="$review->id" />
        @endforeach
        </tbody>
    </table>
    {{ $reviews->links() }}
</div>
