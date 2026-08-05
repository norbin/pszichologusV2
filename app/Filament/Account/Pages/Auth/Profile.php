<?php

namespace App\Filament\Account\Pages\Auth;

use Filament\Auth\Pages\EditProfile;

class Profile extends EditProfile
{
    public ?string $roleName = null;

    public ?string $reviews = null;

    public function mount(): void
    {
        parent::mount();

        $this->roleName = $this->getUser()->primaryRole()?->name;

        $this->reviews = $this->getUser()->reviews;
    }
}
