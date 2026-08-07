<?php

namespace App\Listeners;

use App\Events\ProgramSubscriber;
use App\Jobs\Program\ProgramSubscriptionJob;
use Illuminate\Support\Facades\Log;

class SendProgramSubscriberNotification
{
    /**
     * Handle the program.
     */
    public function handle(ProgramSubscriber $event): void
    {
        $user = $event->user;

        Log::info('Program Subscription event received.', [
            'user_id' => $user->id,
            'user_email' => $user->email,
        ]);

        ProgramSubscriptionJob::dispatch(
            $event->program,
            $event->user,
        )->afterCommit();
    }
}
