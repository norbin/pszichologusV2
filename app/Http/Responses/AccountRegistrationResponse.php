<?php

namespace App\Http\Responses;

use Filament\Auth\Http\Responses\Contracts\RegistrationResponse as RegistrationResponseContract;
use Illuminate\Http\RedirectResponse;
use Livewire\Features\SupportRedirects\Redirector;

class AccountRegistrationResponse implements RegistrationResponseContract
{
    public function toResponse(mixed $request): RedirectResponse|Redirector
    {
        return redirect()->route('home');
    }
}
