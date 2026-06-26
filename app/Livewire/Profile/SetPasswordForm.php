<?php

namespace App\Livewire\Profile;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;

class SetPasswordForm extends Component
{
    public string $password = '';

    public string $password_confirmation = '';

    public function setPassword(): void
    {
        $this->validate([
            'password' => ['required', 'string', Password::default(), 'confirmed'],
        ]);

        Auth::user()->forceFill([
            'password' => Hash::make($this->password),
        ])->save();

        $this->reset(['password', 'password_confirmation']);

        $this->dispatch('saved');
    }

    public function render(): mixed
    {
        return view('livewire.profile.set-password-form');
    }
}
