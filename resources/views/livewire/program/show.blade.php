<article>
    <x-slot name="title">
        {{ $program->title }}
    </x-slot>

    @push('seo')
        @if(!app()->environment('testing'))
            <x-seo :data="\App\Facades\Seo::getSeoData($program)" />
        @endif
    @endpush

    @php
        $image = $program->images->first();
    @endphp

    <x-public-page :eyebrow="__('Program')" :title="$program->title">
        @if (session('message'))
            <div class="mb-8">
                <x-flash-message type="{{ session('message-type', 'success') }}" />
            </div>
        @endif

        @if($image)
            <div class="mb-10 overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-900">
                <img class="max-h-[34rem] w-full object-cover" src="{{ $image->url }}" alt="{{ $image->name }}">
            </div>
        @endif

        <div class="mx-auto grid max-w-5xl gap-10 lg:grid-cols-[1fr_18rem]">
            <div>
                <x-typography>
                    {!! $program->description !!}
                </x-typography>

                @if($isSubscribed)
                    <section class="mt-8 rounded-lg border border-gray-200 bg-gray-50 p-5 dark:border-gray-700 dark:bg-gray-900">
                        <p class="text-sm font-semibold">
                            {{ __('You are already subscribed to this program') }}
                        </p>

                        <a
                            href="{{ $calendarUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-4 inline-flex items-center justify-center rounded-md bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 dark:bg-teal-300 dark:text-teal-950 dark:hover:bg-teal-200 dark:focus:ring-offset-gray-950"
                        >
                            {{ __('Add to Calendar') }}
                        </a>
                    </section>
                @endif
            </div>

            <aside class="h-fit rounded-lg border border-gray-200 bg-gray-50 p-5 dark:border-gray-700 dark:bg-gray-900">
                <dl class="space-y-5 text-sm text-gray-600 dark:text-gray-300">
                    <div>
                        <dt class="font-semibold text-gray-950 dark:text-white">{{ __('Start Date') }}</dt>
                        <dd class="mt-1">{{ \Carbon\Carbon::make($program->date)->translatedFormat('Y F d l H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-950 dark:text-white">{{ __('Location') }}</dt>
                        <dd class="mt-1">{{ $program->location }}</dd>
                    </div>
                </dl>

                @if($isSubscribable)
                    <button
                        class="mt-6 inline-flex w-full items-center justify-center rounded-md bg-gray-950 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 disabled:cursor-wait disabled:opacity-70 dark:bg-white dark:text-gray-950 dark:hover:bg-teal-100 dark:focus:ring-offset-gray-900"
                        type="button"
                        wire:click="subscribe"
                        wire:loading.attr="disabled"
                        wire:target="subscribe"
                    >
                        <span wire:loading.remove wire:target="subscribe">{{ __('Subscribe') }}</span>
                        <span wire:loading wire:target="subscribe">{{ __('Sending...') }}</span>
                    </button>
                @endif
            </aside>
        </div>
    </x-public-page>
</article>
