@component('mail::message')
    {{ __('Dear :name!', ['name' => $customer->name]) }}

    {{ __('Thanks so much for your interest in my site! I’ll be contacting you soon to provide more information or answer any questions you may have.') }}

    {{ __('Best Regards') }}
    {{ __('Gáti Szilvia') }}
@endcomponent
