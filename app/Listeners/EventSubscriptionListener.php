<?php

namespace App\Listeners;

use App\Events\EventSubscription;
use App\Jobs\Event\SubscriptionToAdmin;
use App\Jobs\Event\SubscriptionToUser;

class EventSubscriptionListener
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
    public function handle(EventSubscription $event): void
    {
        SubscriptionToUser::dispatch($event);
        SubscriptionToAdmin::dispatch($event);
    }
}
