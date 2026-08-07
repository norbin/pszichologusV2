<x-mail::message>
    {{ __('Dear :name!', ['name' => $subscriber->name]) }}<br><br>

    {{ __('Thanks so much for subscribing to :program. I ll be contacting you soon to provide more information.', ['program' => $program->title]) }}

    {{ __('Best Regards:') }}<br>
    {{ __('Gáti Szilvia') }}
</x-mail::message>>
