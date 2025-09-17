<div class="max-w-4xl mx-auto p-6 bg-white shadow-md rounded-lg dark:border-gray-800 dark:bg-gray-800">
    <x-slot name="title">
        {{ $event->title }}
    </x-slot>
    @push('seo')
        @if(!app()->environment('testing'))
            <x-seo :data="\App\Facades\Seo::getSeoData($event)" />
        @endif
    @endpush
    <h2 class="mt-2 text-2xl font-semibold text-gray-800 dark:text-white text-center">
        {{ $event->title }}
    </h2>
    @if (session('message'))
        <x-flash-message type="{{ session('message-type', 'success') }}" />
    @endif
    <!-- Event Image -->
    <div class="overflow-hidden rounded-lg pt-4">
        @if(isset($event->images))
            @foreach($event->images as $key => $image)
                @if($loop->first)
                    <img class="object-cover w-full" src="{{ asset('storage/' . $image->path . $image->name) }}" alt="{{ $image->name }}">
                @endif
            @endforeach
        @else
            <img
                src="https://via.placeholder.com/800x400"
                alt="Event Image"
                class="w-full object-cover"
            />
        @endif
    </div>

    <!-- Event Content -->
    <div class="mt-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
            {{ $event->title }}
        </h1>

        <div class="pt-1">
            <p class="text-gray-700 text-base mb-4 dark:text-gray-50">
                {!! $event->description !!}
            </p>
        </div>

        <!-- Event Details -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600 dark:text-gray-200 pt-4">
            <div>
                <span class="font-semibold">{{ __('Start Date') }} : </span> {{ \Carbon\Carbon::make($event->date)->translatedFormat('Y F d l H:i') }}
            </div>
            <div class="col-span-2">
                <span class="font-semibold">{{ __('Location') }} : </span> {{ $event->location }}
            </div>
        </div>

        <!-- Subscription Button -->
        <div class="mt-6">
            <button
                class="px-6 py-3 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition" wire:click="subscribe"
            >
                {{ __('Subscribe') }}
            </button>
        </div>
    </div>
</div>
