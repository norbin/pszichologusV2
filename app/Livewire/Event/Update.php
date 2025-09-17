<?php

namespace App\Livewire\Event;

use App\Livewire\Forms\Event\Update\EventForm;
use App\Livewire\Forms\Event\Update\ImageForm;
use App\Livewire\Forms\Event\Update\SeoForm;
use App\Models\Event;
use App\Models\Image;
use App\Models\Seo;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithFileUploads;

class Update extends Component
{
    use WithFileUploads;

    public Event $event;

    public EventForm $eventForm;

    public ImageForm $imageForm;

    public SeoForm $seoForm;

    public function mount(Event $event)
    {
        $this->event = $event->load(['images', 'seo']);

        $this->eventForm->set_event($event);

        $image = $this->event->images()->first();
        if ($image instanceof Image) {
            $this->imageForm->set_image($image);
        }

        $seo = $this->event->seo()->first();
        if ($seo instanceof Seo) {
            $this->seoForm->set_seo($seo);
        }
    }

    public function update()
    {
        $event = $this->eventForm->update_event($this->event);

        $this->imageForm->store_image($this->event);

        $this->seoForm->update_seo($this->event);

        Log::info("Event $event->title updated", ['id' => $event->id]);

        session()->flash('flash.banner', __("Event $event->title updated"));

        return $this->redirect(route('events.show', ['event' => $event]));
    }

    public function deleteImage()
    {
        $this->imageForm->delete_image($this->event);

        Log::info('Image deleted', ['id' => $this->event->id]);

        session()->flash('flash.banner', __('Image for :title deleted', ['title' => $this->event->title]));

        return $this->redirect(route('events.update', ['event' => $this->event]));
    }

    public function render()
    {
        return view('livewire.event.update');
    }
}
