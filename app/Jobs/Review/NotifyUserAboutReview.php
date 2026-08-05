<?php

namespace App\Jobs\Review;

use App\Mail\Review\MailToUser;
use App\Models\Review;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

class NotifyUserAboutReview implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 60;

    public function __construct(
        public Review $review
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $review = $this->review->loadMissing('user');

        if (! $review->user) {
            throw new RuntimeException(
                "No user found for review {$review->id}."
            );
        }

        Mail::to($review->user)->send(
            new MailToUser($review)
        );

        Log::info('Review confirmation email sent to user.', [
            'review_id' => $review->id,
            'user_id' => $review->user->id,
        ]);
    }
}
