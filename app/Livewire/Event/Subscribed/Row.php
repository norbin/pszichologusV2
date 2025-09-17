<?php

namespace App\Livewire\Event\Subscribed;

use App\Events\EventUnSubscription;
use App\Models\Event;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class Row extends Component
{
    public $event;

    public function mount(Event $event)
    {
        $this->event = $event;
    }

    public function unSubscribe()
    {
        if (auth()->check()) {
            $user = auth()->user();
            $result = auth()->user()->unSubscribeEvent($this->event);
            if ($result) {
                Log::info(':user unsubscribed from event :id', ['id' => $this->event->id, 'user' => $user->id]);
                session()->flash('flash.banner', __('You are now unsubscribed from this event'));
                redirect()->route('events.show', ['event' => $this->event]);
                event(new EventUnSubscription($this->event, $user));
            }
        } else {
            session()->flash('message', 'You need to be logged in to unsubscribe from this event.');
            session()->flash('message-type', 'danger');
        }
    }

    public function render()
    {
        return view('livewire.event.subscribed.row')
            ->with(['event' => $this->event]);
    }
}
