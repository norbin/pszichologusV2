<?php

namespace App\Listeners;

use App\Events\ContactMessages;
use App\Jobs\Contact\AdminNotificationJob;
use App\Jobs\Contact\CustomerSubmittedJob;

class ContactMessagesListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ContactMessages $event): void
    {
        CustomerSubmittedJob::dispatch($event->customer);
        AdminNotificationJob::dispatch($event->customer);
    }
}
