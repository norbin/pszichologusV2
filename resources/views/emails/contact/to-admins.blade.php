@component('mail::message')
    {{ __('Hi Admin,') }}

    {{ __('A contact mail received from site from: :email', ['email' => $customer->email]) }}

    {{ __('His/Her name is: :name', ['name' => $customer->name]) }}

    {{ __('The message is: :message', ['message' => $customer->message]) }}
@endcomponent
