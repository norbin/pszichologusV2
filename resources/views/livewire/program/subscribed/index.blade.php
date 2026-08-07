<div>
    <x-slot name="title">
        {{ __('My Programs') }}
    </x-slot>
    @push('seo')
        @if(!app()->environment('testing'))
            <x-seo :data="\App\Facades\Seo::getSeoForPrograms()" />
        @endif
    @endpush
    @if (session('message'))
        <x-flash-message type="{{ session('message-type', 'success') }}" />
    @endif
    @if($programs->isEmpty())
        <div class="pt-1 mt-10">
            <p class="text-gray-700 text-base mb-4 dark:text-gray-50">
                <span>{{ __('You do not have any active subscription yet.') }}</span>
            </p>
        </div>
    @endif
    @foreach($programs as $program)
        <livewire:program.subscribed.row :program="$program" :key="$program->id" />
    @endforeach
</div>
