<tr class="border-b dark:border-gray-700">
    <td class="px-4 py-3 whitespace-nowrap dark:text-white text-center">
        <a href="{{ route('articles.show', $article) }}" class="text-blue-600 hover:text-blue-800 max-w-xs truncate block">
            {{ Str::limit($article->title, 50) }}
        </a>
    </td>
    <td class="px-4 py-3 whitespace-nowrap dark:text-white text-center">
        <button wire:click="togglePublish" class="mx-auto">
            @if($article->published)
                <x-icons.check-circle />
            @else
                <x-icons.x-circle />
            @endif
        </button>
    </td>
    <td class="px-4 py-3 whitespace-nowrap dark:text-white text-center">
        <a href="{{ route('articles.update', $article) }}" class="inline-block">
            <x-icons.edit />
        </a>
    </td>
    <td class="px-4 py-3 whitespace-nowrap dark:text-white flex justify-center">
        <div wire:click="destroy()" wire:confirm="{{ __('Are you sure you want to delete this article?') }}" >
            <x-icons.trash />
        </div>
    </td>
</tr>
