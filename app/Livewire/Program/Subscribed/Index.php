<?php

namespace App\Livewire\Program\Subscribed;

use Livewire\Component;

class Index extends Component
{
    public $programs;

    public function mount()
    {
        $user = auth()->user();
        $this->programs = $user->subscribed();
    }

    public function render()
    {
        return view('livewire.program.subscribed.index')
            ->with(['programs' => $this->programs]);
    }
}
