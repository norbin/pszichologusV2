<?php

namespace App\Listeners;

use App\Events\EventUnSubscription;
use App\Jobs\Event\UnSubscriptionToAdmin;
use App\Jobs\Event\UnSubscriptionToUser;

class EventUnSubscriptionListener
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
    public function handle(EventUnSubscription $event): void
    {
        UnSubscriptionToAdmin::dispatch($event);
        UnSubscriptionToUser::dispatch($event);
    }
}
