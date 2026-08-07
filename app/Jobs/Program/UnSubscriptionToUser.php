<?php

namespace App\Jobs\Program;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class UnSubscriptionToUser implements ShouldQueue
{
    use Queueable;

    public $program;

    /**
     * Create a new job instance.
     */
    public function __construct($program)
    {
        $this->program = $program;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (! $this->program->user) {
            Log::error('NotifyUserAboutReview not found in program.');

            return;
        }

        $userId = $this->program->user->id ?? null;

        try {
            Mail::to($this->program->user->email)->send(new \App\Mail\Program\UnSubscriptiontoUser($this->program));
            Log::info('NotifyUserAboutReview '.$userId.' unsubscribed successfully');
        } catch (\Exception $e) {
            Log::error('Error sending mail to user '.$userId.': '.$e->getMessage());
        }
    }
}
