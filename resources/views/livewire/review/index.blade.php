<div>
    <x-slot name="title">
        {{ __('Reviews') }}
    </x-slot>

    @push('seo')
        @if(!app()->environment('testing'))
            <x-seo :data="\App\Facades\Seo::getSeoForReviews()" />
        @endif
    @endpush

    <x-public-page
        :eyebrow="__('Reviews')"
        :title="__('Reviews')"
        :description="__('Client feedback and reflections from previous work together.')"
    >
        @if (session('message'))
            <div class="mb-8">
                <x-flash-message type="{{ session('message-type', 'success') }}" />
            </div>
        @endif

        <div class="grid gap-5">
            @foreach($reviews as $review)
                <article class="grid gap-5 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900 sm:grid-cols-[1fr_auto]">
                    <div class="space-y-4">
                        <x-typography class="text-gray-800 dark:text-gray-100">
                            {!! $review->content !!}
                        </x-typography>

                        <div class="flex items-center gap-3">
                            <div class="flex">
                                @for($i = 0; $i < $review->rating; $i++)
                                    <x-star-yellow />
                                @endfor
                            </div>

                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                <span>
                                    @if($review->is_anonymous)
                                        {{ $review->anonymous_name }}
                                    @else
                                        {{ $review->user->name }}
                                    @endif
                                </span>
                                <span aria-hidden="true"> · </span>
                                <time>{{ \Illuminate\Support\Carbon::parse($review->updated_at)->format('Y-m-d') }}</time>
                            </div>
                        </div>
                    </div>

                    <div>
                        @if($review->images && ! $review->images->isEmpty())
                            @foreach($review->images as $image)
                                @if($loop->first)
                                    <img class="h-24 w-24 rounded-lg object-cover" src="{{ $image->url }}" alt="{{ $image->name }}">
                                @endif
                            @endforeach
                        @else
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url('reviews-images/review-google.jpeg') }}" class="h-24 w-24 rounded-lg object-cover" alt="review default page">
                        @endif
                    </div>
                </article>
            @endforeach

            <div class="flex justify-center pt-4">
                <button
                    class="inline-flex items-center justify-center rounded-md bg-gray-950 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 dark:bg-white dark:text-gray-950 dark:hover:bg-teal-100 dark:focus:ring-offset-gray-900"
                    type="button"
                    wire:click="addReview"
                >
                    {{ __('Add Review') }}
                </button>
            </div>
        </div>
    </x-public-page>
</div>
