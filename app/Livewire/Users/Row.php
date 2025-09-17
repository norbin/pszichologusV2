<?php

namespace App\Livewire\Users;

use App\Livewire\Forms\Users\UsersForm;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class Row extends Component
{
    public UsersForm $form;

    public $user;

    public $roles;

    public function mount(User $user)
    {
        $this->user = $user;
        $this->roles = Role::all();
    }

    public function update($userId)
    {
        if ($this->form->role !== null) {

            $role_name = $this->form->update($userId);

            $user = User::find($userId);

            session()->flash('flash.banner', "Role of $user->name updated to $role_name successfully.");

            Log::info("Role of $user->name updated to $role_name successfully.");

            return redirect()->route('users');
        }
    }

    public function delete()
    {
        $this->form->destroy($this->user);

        session()->flash('flash.banner', 'user deleted successfully.');

        Log::info('user deleted successfully');

        return redirect()->route('users');
    }

    public function render()
    {
        return view('livewire.users.row')
            ->with('roles', $this->roles);
    }
}
