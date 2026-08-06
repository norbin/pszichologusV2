<?php

namespace App\Livewire\Contact;

use App\Events\ContactMessages;
use App\Livewire\Forms\ContactForm;
use App\Models\ServiceCost;
use Livewire\Component;

class Contact extends Component
{
    public ContactForm $form;

    public function save()
    {
        $contact = $this->form->store();

        if (! $contact->exists) {
            // Honeypot submission: show a fake success response.
            session()->flash(
                'flash.banner',
                __('Your message has been sent successfully.')
            );

            return redirect(route('contact'));
        }

        event(new ContactMessages($contact));

        session()->flash('flash.banner', __('Your message has been sent successfully.'));

        return redirect(route('contact'));
    }

    public function render()
    {
        return view('livewire.contact.contact')
            ->with('serviceCosts', ServiceCost::query()->oldest('id')->get())
            ->layout('layouts.visitor');
    }
}
