<?php

namespace App\Livewire\Forms\Event\Update;

use App\Models\Event;
use Illuminate\Validation\Rule;
use Livewire\Form;

class EventForm extends Form
{
    public $title;

    public $description;

    public $date;

    public $location;

    public ?Event $event;

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'min:5',
                Rule::unique('events')->ignore($this->event),
            ],
            'description' => 'required|string',
            'date' => 'required|date',
            'location' => 'string',
        ];
    }

    public function set_event(Event $event)
    {
        $this->event = $event;
        $this->title = $event->title;
        $this->description = $event->description;
        $this->date = $event->date;
        $this->location = $event->location;
    }

    public function update_event(Event $event)
    {
        $this->validate();

        $event->update([
            'title' => $this->title,
            'description' => $this->description,
            'date' => $this->date,
            'location' => $this->location,
        ]);

        return $event;
    }
}
