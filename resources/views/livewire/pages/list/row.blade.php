<tr class="border-b dark:border-gray-700">
    <td class="px-4 py-3 whitespace-nowrap dark:text-white">
        <a href="{{ route('pages.show', $page) }}" class="text-blue-600 hover:text-blue-800 max-w-xs truncate block">
            {{ Str::limit($page->title, 50) }}
        </a>
    </td>
    <td class="px-4 py-3 whitespace-nowrap dark:text-white text-center">
        <button wire:click="togglePublish">
            @if($page->published)
                <x-icons.check-circle />
            @else
                <x-icons.x-circle />
            @endif
        </button>
    </td>
    <td class="px-4 py-3 whitespace-nowrap dark:text-white text-center">
        <a href="{{ route('pages.update', $page) }}" class="inline-block">
            <x-icons.edit />
        </a>
    </td>
    <td class="px-4 py-3 whitespace-nowrap dark:text-white flex justify-center">
        <div wire:click="destroy()" wire:confirm="{{ __('Are you sure you want to delete this page?') }}">
            <x-icons.trash />
        </div>
    </td>
</tr>
