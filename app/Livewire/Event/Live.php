<?php

namespace App\Livewire\Event;

use App\Models\Event;
use Livewire\Component;

class Live extends Component
{
    public $events;

    public function mount()
    {
        $this->events = Event::with('images')->latest()->whereDate('date', '>=', now())->get();
    }

    public function render()
    {
        return view('livewire.event.live')
            ->with(['events' => $this->events])
            ->layout('layouts.visitor');
    }
}
