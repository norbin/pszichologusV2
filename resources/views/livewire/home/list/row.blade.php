<tr class="border-b dark:border-gray-700">
    <td class="px-4 py-3 whitespace-nowrap dark:text-white text-center">
        <span class="max-w-xs truncate block">
            {{ Str::limit($home->title, 50) }}
        </span>
    </td>
    <td class="px-4 py-3 whitespace-nowrap dark:text-white text-center">
        @if($home->url)
            <a href="{{ $home->url }}" class="max-w-xs truncate block text-[#00aaba] hover:text-[#008f9d]">
                {{ Str::limit($home->url, 50) }}
            </a>
        @else
            <span class="text-gray-400">-</span>
        @endif
    </td>
    <td class="px-4 py-3 whitespace-nowrap dark:text-white text-center">
        @if($home->image)
            <span class="max-w-xs truncate block">
                {{ Str::limit($home->image, 50) }}
            </span>
        @else
            <span class="text-gray-400">-</span>
        @endif
    </td>
    <td class="px-4 py-3 whitespace-nowrap dark:text-white text-center">
        <a href="{{ route('home.update', $home) }}" class="inline-block">
            <x-icons.edit />
        </a>
    </td>
    <td class="px-4 py-3 whitespace-nowrap dark:text-white flex justify-center">
        <div wire:click="destroy()" wire:confirm="{{ __('Are you sure you want to delete this home content?') }}" >
            <x-icons.trash />
        </div>
    </td>
</tr>
