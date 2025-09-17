<?php

namespace App\Jobs\Review;

use App\Mail\Review\MailToAdmin;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class Admin implements ShouldQueue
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
                Mail::to($admin)->send(new MailToAdmin($this->event));
                $userId = $this->event->user->id;
                $eventName = $this->event->event->title;
                Log::info('Review Created notification email sent to admin about user : '.$userId.'  subscribed to '.$eventName);
            } catch (\Exception $e) {
                Log::error('Error sending email to admin: - '.$e->getMessage());
            }
        }
    }
}
