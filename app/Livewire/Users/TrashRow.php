<?php

namespace App\Livewire\Users;

use Illuminate\Support\Facades\Log;
use Livewire\Component;

class TrashRow extends Component
{
    public $user;

    public function restore()
    {
        $this->user->restore();

        session()->flash('flash.banner', 'user restored successfully.');

        Log::info('user restored successfully');

        return redirect()->route('users');
    }

    public function render()
    {
        return view('livewire.users.trash-row');
    }
}
