<div class="mx-auto overflow-hidden rounded-lg bg-white dark:bg-gray-800 shadow   dark:border-gray-700">
    <x-slot name="title">
        {{ __('Reviews') }}
    </x-slot>
    @push('seo')
        @if(!app()->environment('testing'))
            <x-seo :data="\App\Facades\Seo::getSeoForReviews()" />
        @endif
    @endpush
    @if (session('message'))
        <x-flash-message type="{{ session('message-type', 'success') }}" />
    @endif
    <ul class="divide-y divide-gray-100 py-2 px-4">
        @foreach($reviews as $review)
            <li class="flex py-4 dark:text-white ">
                <div class="mr-4 flex-1">
                    <h4 class="text-lg font-medium text-gray-900 dark:text-white">{!! $review->content !!}</h4>
                    <div class="flex flex-row">
                        @for($i = 0; $i < $review->rating; $i++)
                            <x-star-yellow />
                        @endfor
                    </div>
                    <div class="mt-1 text-sm text-gray-400 dark:text-white">
                        <span>
                            @if($review->is_anonymous)
                                {{ $review->anonymous_name }}
                            @else
                                {{ $review->user->name }}
                            @endif
                        </span> • <time>{{ \Illuminate\Support\Carbon::parse($review->updated_at)->format('Y-m-d') }}</time>
                    </div>
                </div>
                <div>
                    @if($review->images && !$review->images->isEmpty() )
                        @foreach($review->images as $key => $image)
                            @if($loop->first)
                                <img class="h-20 w-20 rounded-lg object-cover" src="{{ asset('storage/' . $image->path . $image->name) }}" alt="{{ $image->name }}">
                            @endif
                        @endforeach
                    @else
                        <img src="{{ asset('storage/reviews-images/review-google.jpeg') }}" class="h-20 w-20 rounded-lg object-cover" alt="review default page">
                    @endif
                </div>
            </li>
        @endforeach
            <li class="flex py-4 dark:text-white ">
                <div class="mr-4 flex-1">
                    <button
                        class="px-6 py-3 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition" wire:click="addReview"
                    >
                        {{ __('Add Review') }}
                    </button>
                </div>
            </li>
    </ul>
</div>

