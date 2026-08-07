@component('mail::message')
    {{ __('Dear :name!', ['name' => $program->user->name]) }}<br><br>

    {{ __('Sadly accept you unsubscribe from :program. I’ll be contacting you soon to provide more information.', ['program' => $program->program->title]) }}<br>

    {{ __('Best Regards:') }}<br>
    {{ __('Gáti Szilvia') }}
@endcomponent
