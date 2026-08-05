<x-mail::message>
    # {{ __('Dear :name!', ['name' => $review->user->name]) }}

    {{ __('Thanks so much for your review.') }}

    {{ __('Best Regards:') }}
    {{ __('Gáti Szilvia') }}
</x-mail::message>>
