<?php

namespace App\Listeners;

use App\Events\ContactMessages;
use App\Jobs\Contact\AdminNotificationJob;
use App\Jobs\Contact\CustomerSubmittedJob;
use Illuminate\Support\Facades\Log;

class ContactMessagesListener
{
    /**
     * Handle the event.
     */
    public function handle(ContactMessages $event): void
    {
        Log::info('Contact message created event received', [
            'contact_id' => $event->contact->id,
        ]
        );

        CustomerSubmittedJob::dispatch($event->contact);
        AdminNotificationJob::dispatch($event->contact);
    }
}
