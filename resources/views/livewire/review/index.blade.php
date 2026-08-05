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
        :title="__('Reviews and opinions')"
        :description="__('Client feedback and reflections from previous work together.')"
    >
        @if (session('message'))
            <div class="mb-8">
                <x-flash-message type="{{ session('message-type', 'success') }}" />
            </div>
        @endif

        <section
            class="mb-8 grid gap-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900 md:grid-cols-2"
            aria-labelledby="rating-summary-title"
        >
            <div class="flex flex-col items-center justify-center text-center md:border-r md:border-gray-200 md:pr-8 dark:md:border-gray-700">
                <h2 id="rating-summary-title" class="text-sm font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                    {{ __('Average rating') }}
                </h2>
                <p class="mt-2 text-6xl font-bold tracking-tight text-gray-950 dark:text-white">
                    {{ \Illuminate\Support\Number::format($averageRating, precision: 1, locale: 'hu') }}
                </p>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('Based on :count reviews', ['count' => $reviewCount]) }}
                </p>
            </div>

            <div>
                <h3 class="sr-only">{{ __('Rating distribution') }}</h3>
                <table class="w-full border-separate border-spacing-y-3">
                    <caption class="sr-only">{{ __('Rating distribution') }}</caption>
                    <tbody>
                        @foreach($ratingDistribution as $rating => $distribution)
                            <tr>
                                <th scope="row" class="w-12 pr-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">
                                    {{ $rating }} <span class="text-yellow-400" aria-hidden="true">★</span>
                                </th>
                                <td class="w-full">
                                    <div class="h-3 overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                                        <div
                                            class="h-full rounded-full bg-teal-600"
                                            style="width: {{ $distribution['percentage'] }}%"
                                            role="progressbar"
                                            aria-label="{{ __(':rating star ratings', ['rating' => $rating]) }}"
                                            aria-valuenow="{{ $distribution['percentage'] }}"
                                            aria-valuemin="0"
                                            aria-valuemax="100"
                                        ></div>
                                    </div>
                                </td>
                                <td class="w-14 pl-3 text-right text-sm tabular-nums text-gray-500 dark:text-gray-400">
                                    {{ $distribution['percentage'] }}%
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <div class="flex justify-center pb-8 pt-4">
            <button
                class="inline-flex items-center justify-center rounded-md bg-gray-950 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 dark:bg-white dark:text-gray-950 dark:hover:bg-teal-100 dark:focus:ring-offset-gray-900"
                type="button"
                wire:click="addReview"
            >
                {{ __('Add Review') }}
            </button>
        </div>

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
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </x-public-page>
</div>
