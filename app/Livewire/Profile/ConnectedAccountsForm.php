<?php

namespace App\Livewire\Profile;

use App\Models\ConnectedAccount;
use App\Service\OAuthProviderService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Jetstream\Jetstream;
use Livewire\Component;

class ConnectedAccountsForm extends Component
{
    public bool $confirmingAccountRemoval = false;

    public ?int $accountIdBeingRemoved = null;

    public string $password = '';

    public function getProvidersProperty(): Collection
    {
        return app(OAuthProviderService::class)->enabledProviders();
    }

    public function getAccountsProperty(): Collection
    {
        return Auth::user()->connectedAccounts()->get();
    }

    public function setAvatarAsProfilePhoto(int $connectedAccountId): void
    {
        abort_unless(Jetstream::managesProfilePhotos(), 404);

        $account = $this->account($connectedAccountId);

        Gate::authorize('update', $account);

        if (blank($account->avatar_path)) {
            return;
        }

        Auth::user()->forceFill([
            'profile_photo_path' => $account->avatar_path,
        ])->save();

        $this->dispatch('saved');
    }

    public function confirmRemoveAccount(int $connectedAccountId): void
    {
        $this->account($connectedAccountId);

        $this->accountIdBeingRemoved = $connectedAccountId;
        $this->password = '';
        $this->confirmingAccountRemoval = true;
    }

    public function removeConnectedAccount(): void
    {
        if (is_null($this->accountIdBeingRemoved)) {
            return;
        }

        $user = Auth::user();

        if (! Hash::check($this->password, $user->getAuthPassword())) {
            throw ValidationException::withMessages([
                'password' => [__('The provided password was incorrect.')],
            ]);
        }

        $account = $this->account($this->accountIdBeingRemoved);

        Gate::authorize('delete', $account);

        $account->delete();

        $this->confirmingAccountRemoval = false;
        $this->accountIdBeingRemoved = null;
        $this->password = '';

        $this->dispatch('saved');
    }

    public function render(): mixed
    {
        return view('livewire.profile.connected-accounts-form');
    }

    private function account(int $connectedAccountId): ConnectedAccount
    {
        return Auth::user()->connectedAccounts()->findOrFail($connectedAccountId);
    }
}
