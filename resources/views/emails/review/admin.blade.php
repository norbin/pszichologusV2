<x-mail::message>
    # {{ __('Hi Admin,') }}

    {{ __('Good news!') }}

    {{ __(':user_email sent a review to your site.', ['user_email' => $review->user->email]) }}

    {{ __('Best Regards:') }}
    {{ __('System') }}
</x-mail::message>>
