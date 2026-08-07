@component('mail::message')
    {{ __('Hi NotifyAdminAboutReview,') }}<br><br>
    {{ __('Sad news!') }}<br>
    {{ __(':user_email unsubscribed from :program.', ['user_email' => $program->user->email, 'program' => $program->program->title]) }}
@endcomponent
