<?php

namespace App\Jobs\Event;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class UnSubscriptionToUser implements ShouldQueue
{
    use Queueable;

    public $event;

    /**
     * Create a new job instance.
     */
    public function __construct($event)
    {
        $this->event = $event;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (! $this->event->user) {
            Log::error('User not found in event.');

            return;
        }

        $userId = $this->event->user->id ?? null;

        try {
            Mail::to($this->event->user->email)->send(new \App\Mail\Event\UnSubscriptiontoUser($this->event));
            Log::info('User '.$userId.' unsubscribed successfully');
        } catch (\Exception $e) {
            Log::error('Error sending mail to user '.$userId.': '.$e->getMessage());
        }
    }
}
