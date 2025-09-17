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

    public function update($userId)
    {
        /** @var \App\Models\User $user */
        $user = User::findOrFail($userId);

        /** @var \App\Models\Role $roleModel */
        $roleModel = Role::findOrFail($this->role);

        $user->assignRole($roleModel);

        if ($user->role instanceof Role) {
            return $user->role->name;
        }
    }

    public function destroy($user)
    {
        $user->delete();
    }
}
