@component('mail::message')
    {{ __('Hi Admin,') }}<br><br>
    {{ __('Sad news!') }}<br>
    {{ __(':user_email unsubscribed from :event.', ['user_email' => $event->user->email, 'event' => $event->event->title]) }}
@endcomponent
