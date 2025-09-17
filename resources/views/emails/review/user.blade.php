@component('mail::message')
    {{ __('Dear :name!', ['name' => $event->user->name]) }}

    {{ __('Thanks so much for your review.') }}

    {{ __('Best Regards:') }}<br>
    {{ __('Gáti Szilvia') }}
@endcomponent
