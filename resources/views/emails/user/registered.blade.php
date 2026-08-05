<x-mail::message>
    # {{ __('Hi Admin,') }}

    {{ __('Good news!') }}

    {{ __(':user_email registered on your site.', [
        'user_email' => $user->email,
    ]) }}

    {{ __('Registered user: :name', [
        'name' => $user->name,
    ]) }}

    {{ __('Registration date: :date', [
        'date' => $user->created_at?->format('Y. m. d. H:i'),
    ]) }}
</x-mail::message>
