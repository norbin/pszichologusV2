<?php

namespace App\Jobs\Program;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class UnSubscriptionToAdmin implements ShouldQueue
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
        foreach (User::admins()->get() as $admin) {
            try {
                Mail::to($admin)->send(new \App\Mail\Program\UnSubscriptiontoAdmin($this->program));
                $userId = $this->program->user->id;
                $eventName = $this->program->program->title;
                Log::info('Program unsubscription notification email sent to admin about user : '.$userId.'  unsubscribed from '.$eventName);
            } catch (\Exception $e) {
                Log::error('Error sending email to admin: - '.$e->getMessage());
            }
        }
    }
}
