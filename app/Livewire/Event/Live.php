<?php

namespace App\Livewire\Event;

use App\Models\Event;
use Livewire\Component;

class Live extends Component
{
    public $events;

    public function mount()
    {
        $this->events = Event::with('images')
            ->where('published', true)
            ->whereDate('date', '>=', now())
            ->latest()
            ->get();
    }

    public function render()
    {
        return view('livewire.event.live')
            ->with(['events' => $this->events])
            ->layout('layouts.visitor');
    }
}
