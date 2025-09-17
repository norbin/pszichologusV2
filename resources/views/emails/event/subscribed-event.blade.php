@component('mail::message')
    {{ __('Dear :name!', ['name' => $event->user->name]) }}<br><br>

    {{ __('Thanks so much for subscribe to :event. I’ll be contacting you soon to provide more information.', ['event' => $event->event->title]) }}
<br><br>
    {{ __('Best Regards:') }}<br>
    {{ __('Gáti Szilvia') }}
@endcomponent
