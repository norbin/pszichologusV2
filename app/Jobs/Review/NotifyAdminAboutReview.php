<?php

namespace App\Jobs\Review;

use App\Mail\Review\MailToAdmin;
use App\Models\Review;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class NotifyAdminAboutReview implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Review $review
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $review = $this->review->load('user');
        foreach (User::admins()->get() as $admin) {
            Mail::to($admin)->send(new MailToAdmin($review));
            Log::info('Review Created notification email sent to admin about user : '.$review->user->id.'  subscribed to '.$review->title);
        }
    }

    public function failed(Throwable $exception): void
    {
        Log::error('Admin review notification job failed.', [
            'review_id' => $this->review->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
