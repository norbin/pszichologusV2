<?php

namespace App\Jobs\Review;

use App\Mail\Review\MailToUser;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class User implements ShouldQueue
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
            Mail::to($this->event->user->email)->send(new MailToUser($this->event));
            Log::info('User '.$userId.' sent a review successfully');
        } catch (\Exception $e) {
            Log::error('Error sending mail to user '.$userId.': '.$e->getMessage());
        }
    }
}
