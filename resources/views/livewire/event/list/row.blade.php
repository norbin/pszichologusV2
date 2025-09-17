<tr class="border-b dark:border-gray-700">
    <td class="px-4 py-3 whitespace-nowrap dark:text-white text-center">
        <a href="{{ route('events.show', $event) }}" class="text-blue-600 hover:text-blue-800 max-w-xs truncate block">
            {{ Str::limit($event->title, 50) }}
        </a>
    </td>
    <td class="px-4 py-3 whitespace-nowrap dark:text-white text-center">
        <span>{{ \Carbon\Carbon::make($event->date)->translatedFormat('Y F d l H:i') }}</span>
    </td>
    <td class="text-center align-middle">
        <button
            wire:click="showUsers"
            class="text-blue-500 hover:underline">
            {{ $event->subscribers->count() }}
        </button>

        <x-modal wire:model="showModal" class="p-6 max-w-lg mx-auto bg-white rounded-lg shadow-lg">
            <div class="text-lg font-semibold text-gray-800 mb-4">
                {{__('Subscribers for Event')}} : {{ $event->name }}
            </div>
            <div class="max-h-60 overflow-auto mb-4">
                <ul class="space-y-2">
                    @foreach($event->subscribers as $subscriber)
                        <li class="text-gray-700">{{ $subscriber->name }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="flex justify-center pb-2">
                <button x-on:click="show = false" class="bg-blue-500 text-white px-4 py-2 rounded">
                    {{__('Close')}}
                </button>
            </div>
        </x-modal>
    </td>
    <td class="px-4 py-3 whitespace-nowrap dark:text-white text-center">
        <a href="{{ route('events.update', $event) }}" class="inline-block">
            <x-icons.edit />
        </a>
    </td>
    <td class="px-4 py-3 whitespace-nowrap dark:text-white flex justify-center">
        <div wire:click="destroy()" wire:confirm="{{ __('Are you sure you want to delete this event?') }}">
            <x-icons.trash />
        </div>
    </td>
</tr>
