@component('mail::message')
    {{ __('Hi Admin,') }}<br><br>
    {{ __('Good news!') }}<br>
    {{ __(':user_email sent a review to your site.', ['user_email' => $event->user->email]) }}
@endcomponent
