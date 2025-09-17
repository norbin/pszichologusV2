<?php

namespace App\Livewire\Event;

use App\Livewire\Forms\Event\CreateForm;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    public CreateForm $form;

    public function mount()
    {
        $this->form->location = config('contact.location');
        $this->form->keywords = config('seo.keywords.default');
        $this->form->robots = config('seo.robots.default');
    }

    public function save()
    {
        $user = Auth::user();

        $event = $this->form->store($user);

        $this->form->store_image($event);

        $this->form->store_seo($event);

        Log::info("Created Event with id {$event->id}");

        session()->flash('flash.banner', __("Event $event->title created"));

        return $this->redirect(route('events.show', ['event' => $event]));
    }

    public function render()
    {
        return view('livewire.event.create');
    }
}
