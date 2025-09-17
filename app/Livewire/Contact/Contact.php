<?php

namespace App\Livewire\Contact;

use App\Events\ContactMessages;
use App\Livewire\Forms\ContactForm;
use Livewire\Component;

class Contact extends Component
{
    public ContactForm $form;

    public function save()
    {
        $customer = $this->form->store();

        event(new ContactMessages($customer));

        session()->flash('flash.banner', __('Your message has been sent successfully.'));

        return redirect()->to('/contact');
    }

    public function render()
    {
        return view('livewire.contact.contact')
            ->layout('layouts.visitor');
    }
}
