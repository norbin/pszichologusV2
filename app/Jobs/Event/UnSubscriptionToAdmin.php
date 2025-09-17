<?php

namespace App\Jobs\Event;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class UnSubscriptionToAdmin implements ShouldQueue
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
        foreach (User::admins()->get() as $admin) {
            try {
                Mail::to($admin)->send(new \App\Mail\Event\UnSubscriptiontoAdmin($this->event));
                $userId = $this->event->user->id;
                $eventName = $this->event->event->title;
                Log::info('Event unsubscription notification email sent to admin about user : '.$userId.'  unsubscribed from '.$eventName);
            } catch (\Exception $e) {
                Log::error('Error sending email to admin: - '.$e->getMessage());
            }
        }
    }
}
