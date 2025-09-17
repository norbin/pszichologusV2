@component('mail::message')
    {{ __('Hi Admin,') }}<br><br>
    {{ __('Good news!') }}<br>
    {{ __(':user_email subscribed to :event.', ['user_email' => $event->user->email, 'event' => $event->event->title]) }}
@endcomponent
