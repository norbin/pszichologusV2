<?php

namespace App\Listeners;

use App\Events\ReviewCreated;
use App\Jobs\Review\Admin;
use App\Jobs\Review\User;

class ReviewCreatedListener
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
    public function handle(ReviewCreated $event): void
    {
        Admin::dispatch($event);
        User::dispatch($event);
    }
}
