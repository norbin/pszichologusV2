<tr class="border-b dark:border-gray-700">
    <td class="px-4 py-3 whitespace-nowrap dark:text-white">
        {{ $review->user->name }}
    </td>
    <td class="px-4 py-3 whitespace-nowrap dark:text-white text-center">
        @if($review->is_anonymous)
            {{ $review->anonymous_name }}
        @else
            <span>{{ __('None') }}</span>
        @endif
    </td>
    <td class="px-4 py-3 whitespace-nowrap dark:text-white text-center">
        <a href="{{ route('reviews') }}" >{!! Str::limit($review->content, 10) !!}</a>
    </td>
    <td class="">
        <div class="flex flex-row inline-block">
            @for($i = 0; $i < $review->rating; $i++)
                <x-star-yellow />
            @endfor
        </div>
    </td>
    <td class="px-4 py-3 whitespace-nowrap dark:text-white flex justify-center">
        <div wire:click="destroy()" wire:confirm="{{ __('Are you sure you want to delete this page?') }}">
            <x-icons.trash />
        </div>
    </td>
</tr>
