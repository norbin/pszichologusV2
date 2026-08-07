<?php

namespace App\Jobs\Contact;

use App\Mail\Contact\MailToUser;
use App\Models\Contact;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class CustomerSubmittedJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public Contact $contact) {}

    public function handle(): void
    {
        try {
            // Send email to User
            Mail::to($this->contact->email)
                ->send(new MailToUser($this->contact));

            Log::info('New contact email message from: '.$this->contact->email);
        } catch (Exception $e) {
            Log::error('Error sending email to contact: '.$e->getMessage());
        }

    }
}
