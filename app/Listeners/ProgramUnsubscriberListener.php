<?php

namespace App\Listeners;

use App\Events\ProgramUnsubscriber;
use App\Jobs\Program\UnSubscriptionToAdmin;
use App\Jobs\Program\UnSubscriptionToUser;

class ProgramUnsubscriberListener
{
    /**
     * Create the program listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the program.
     */
    public function handle(ProgramUnsubscriber $program): void
    {
        UnSubscriptionToAdmin::dispatch($program);
        UnSubscriptionToUser::dispatch($program);
    }
}
