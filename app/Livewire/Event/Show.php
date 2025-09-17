<?php

namespace App\Livewire\Event;

use App\Events\EventSubscription;
use App\Models\Event;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class Show extends Component
{
    public $event;

    public function mount(Event $event)
    {
        $this->event = $event->load(['user', 'images', 'seo']);
    }

    public function subscribe()
    {
        if (auth()->check()) {
            $user = auth()->user();
            $result = auth()->user()->subscribeEvent($this->event);
            if ($result) {
                Log::info(':user subscribed to event :id', ['id' => $this->event->id, 'user' => $user->id]);
                session()->flash('flash.banner', __('You are now subscribed to this event'));
                redirect()->route('events.show', ['event' => $this->event]);
                event(new EventSubscription($this->event, $user));

            } else {
                Log::info(':user already subscribed to event :id', ['id' => $this->event->id, 'user' => $user->id]);
                session()->flash('flash.banner', __('Already subscribed to this event'));
                redirect()->route('events.show', ['event' => $this->event]);
            }
        } else {
            session()->flash('message', 'You need to be logged in to subscribe to this event.');
            session()->flash('message-type', 'danger');

            return redirect(request()->header('Referer')); // Refresh the current page
        }
    }

    public function render()
    {
        return view('livewire.event.show')->with(['event' => $this->event])
            ->layout('layouts.visitor');
    }
}
