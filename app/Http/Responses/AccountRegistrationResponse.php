<?php

namespace App\Http\Responses;

use Filament\Auth\Http\Responses\Contracts\RegistrationResponse as RegistrationResponseContract;
use Illuminate\Http\RedirectResponse;

class AccountRegistrationResponse implements RegistrationResponseContract
{
    public function toResponse(mixed $request): RedirectResponse
    {
        return redirect()->route('home');
    }
}
