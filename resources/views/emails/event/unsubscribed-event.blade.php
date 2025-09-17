@component('mail::message')
    {{ __('Dear :name!', ['name' => $event->user->name]) }}<br><br>

    {{ __('Sadly accept you unsubscribe from :event. I’ll be contacting you soon to provide more information.', ['event' => $event->event->title]) }}<br>

    {{ __('Best Regards:') }}<br>
    {{ __('Gáti Szilvia') }}
@endcomponent
