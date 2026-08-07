<x-mail::message>
    {{ __('Hi NotifyAdminAboutReview,') }}<br><br>
    {{ __('Good news!') }}<br>
    {{ __(':user_email subscribed to :program.', ['user_email' => $subscriber->email, 'program' => $program->title]) }}
</x-mail::message>
