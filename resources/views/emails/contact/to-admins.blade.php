<x-mail::message>
    {{ __('Hi Admin,') }}

    {{ __('A contact mail received from site from: :email', ['email' => $contact->email]) }}

    {{ __('His/Her name is: :name', ['name' => $contact->name]) }}

    {{ __('The message is: :message', ['message' => $contact->message]) }}
</x-mail::message>>
