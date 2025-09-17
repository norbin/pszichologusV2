<div>
    <x-slot name="title">
        {{ __('Live Events') }}
    </x-slot>
    @if($events->isEmpty())
        <div class="pt-1 mt-10">
            <p class="text-gray-700 text-base mb-4 dark:text-gray-50">
                <span>{{ __('There are no active events.') }}</span>
            </p>
        </div>
    @endif
    @foreach($events as $event)
        <div class="max-w-4xl mx-auto p-6 bg-white shadow-md rounded-lg dark:border-gray-800 dark:bg-gray-800 pt-10 mb-10">
            <!-- Event Content -->
            <div class="mt-6">
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
                    {{ $event->title }}
                </h1>

                <div class="pt-1">
                    <p class="text-gray-700 text-base mb-4 dark:text-gray-50">
                        {!! \Livewire\str($event->description)->words(60) !!} .....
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
                        class="px-6 py-3 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                        <a href="{{ route('events.show', ['event' => $event]) }}">{{ __('Go to Event') }}</a>
                    </button>
                </div>
            </div>
        </div>
    @endforeach
</div>
