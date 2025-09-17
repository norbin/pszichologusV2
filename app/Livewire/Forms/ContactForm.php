<?php

namespace App\Livewire\Forms;

use App\Models\Contact;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ContactForm extends Form
{
    #[Validate('required')]
    public $name = '';

    #[Validate('email')]
    public $email = '';

    #[Validate('required')]
    public $message = '';

    public function store()
    {
        $this->validate();

        return Contact::create($this->all());
    }
}
