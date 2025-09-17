<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;

class Index extends Component
{
    public $users;

    public $trashedUsers;

    public function mount()
    {
        $this->users = User::all();
        $this->trashedUsers = User::onlyTrashed()->get();
    }

    public function render()
    {
        return view('livewire.users.index')
            ->with('users', $this->users)
            ->with('trashedUsers', $this->trashedUsers);
    }
}
