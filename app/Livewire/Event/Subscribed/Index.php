<?php

namespace App\Livewire\Event\Subscribed;

use Livewire\Component;

class Index extends Component
{
    public $events;

    public function mount()
    {
        $user = auth()->user();
        $this->events = $user->subscribed();
    }

    public function render()
    {
        return view('livewire.event.subscribed.index')
            ->with(['events' => $this->events]);
    }
}
