<div>
    <x-slot name="title">
        {{ __('My Events') }}
    </x-slot>
    @if (session('message'))
        <x-flash-message type="{{ session('message-type', 'success') }}" />
    @endif
    @if($events->isEmpty())
        <div class="pt-1 mt-10">
            <p class="text-gray-700 text-base mb-4 dark:text-gray-50">
                <span>{{ __('You do not have any active subscription yet.') }}</span>
            </p>
        </div>
    @endif
    @foreach($events as $event)
        <livewire:event.subscribed.row :event="$event" :key="$event->id" />
    @endforeach
</div>
