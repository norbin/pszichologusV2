<?php

namespace App\Livewire\Event\List;

use App\Models\Event;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class Index extends Component
{
    use WithoutUrlPagination, WithPagination;

    public function render()
    {
        $events = Event::with('subscribers')->paginate(15);

        return view('livewire.event.list.index')
            ->with('events', $events);
    }
}
