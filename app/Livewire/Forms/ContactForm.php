<?php

namespace App\Livewire\Forms;

use App\Models\Contact;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ContactForm extends Form
{
    // Honeypot field.
    public ?string $website = null;

    #[Validate('required')]
    public $name = '';

    #[Validate('email')]
    public $email = '';

    #[Validate('required')]
    public $message = '';

    public function store(): Contact
    {
        /*
         * Do not reveal to bots that this is a honeypot.
         * Silently pretend the submission succeeded.
         */
        if (filled($this->website)) {
            $this->reset();

            return new Contact;
        }

        $this->validate();

        $key = 'contact-form:'.request()->ip();

        $contact = RateLimiter::attempt(
            key: $key,
            maxAttempts: 3,
            callback: fn (): Contact => Contact::create([
                'name' => $this->name,
                'email' => $this->email,
                'message' => $this->message,
            ]),
            decaySeconds: 600,
        );

        if ($contact === false) {
            throw ValidationException::withMessages([
                'form.message' => __('Too many messages were submitted. Please try again later.'),
            ]);
        }

        $this->reset();

        return $contact;
    }
}
