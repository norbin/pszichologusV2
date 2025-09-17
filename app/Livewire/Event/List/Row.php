<?php

namespace App\Livewire\Event\List;

use App\Models\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class Row extends Component
{
    public $event;

    public $showModal = false;

    public function mount(Event $event)
    {
        $this->event = $event;
    }

    public function showUsers()
    {
        $this->event->subscribers()->get();
        $this->showModal = true; // Open the modal
    }

    public function destroy()
    {
        $event = $this->event;

        $this->event->subscribers()->delete();
        $this->event->delete();

        if ($image = $this->event->images->first()) {
            Storage::disk('local')->delete($image->full_path);
        }

        session()->flash('message', __("Event $event->title deleted successfully."));
        session()->flash('message-type', 'danger');

        Log::info("Event $event->title deleted", ['event_id' => $this->event->id]);

        return redirect()->route('events.list');

    }

    public function render()
    {
        $event = $this->event->load('subscribers');

        return view('livewire.event.list.row')->with('event', $event);
    }
}
