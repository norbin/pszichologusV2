<?php

namespace App\Livewire\Forms\Users;

use App\Models\Role;
use App\Models\User;
use Livewire\Attributes\Validate;
use Livewire\Form;

class UsersForm extends Form
{
    #[Validate('required|exists:roles,id')]
    public $role;

    public function update($userId): ?string
    {
        /** @var User $user */
        $user = User::findOrFail($userId);

        /** @var Role $roleModel */
        $roleModel = Role::findOrFail($this->role);

        $user->syncRoles([$roleModel]);

        return $roleModel->name;
    }

    public function destroy(User $user): void
    {
        $user->delete();
    }
}
