<article>
    <x-slot name="title">
        {{ $event->title }}
    </x-slot>

    @push('seo')
        @if(!app()->environment('testing'))
            <x-seo :data="\App\Facades\Seo::getSeoData($event)" />
        @endif
    @endpush

    @php
        $image = $event->images->first();
    @endphp

    <x-public-page :eyebrow="__('Event')" :title="$event->title">
        @if (session('message'))
            <div class="mb-8">
                <x-flash-message type="{{ session('message-type', 'success') }}" />
            </div>
        @endif

        @if($image)
            <div class="mb-10 overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-900">
                <img class="max-h-[34rem] w-full object-cover" src="{{ asset('storage/'.$image->path.$image->name) }}" alt="{{ $image->name }}">
            </div>
        @endif

        <div class="mx-auto grid max-w-5xl gap-10 lg:grid-cols-[1fr_18rem]">
            <x-typography>
                {!! $event->description !!}
            </x-typography>

            <aside class="h-fit rounded-lg border border-gray-200 bg-gray-50 p-5 dark:border-gray-700 dark:bg-gray-900">
                <dl class="space-y-5 text-sm text-gray-600 dark:text-gray-300">
                    <div>
                        <dt class="font-semibold text-gray-950 dark:text-white">{{ __('Start Date') }}</dt>
                        <dd class="mt-1">{{ \Carbon\Carbon::make($event->date)->translatedFormat('Y F d l H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-950 dark:text-white">{{ __('Location') }}</dt>
                        <dd class="mt-1">{{ $event->location }}</dd>
                    </div>
                </dl>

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
            </aside>
        </div>
    </x-public-page>
</article>
