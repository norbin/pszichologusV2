<?php

namespace App\Listeners;

use App\Events\ReviewCreated;
use App\Jobs\Review\NotifyAdminAboutReview;
use App\Jobs\Review\NotifyUserAboutReview;
use Illuminate\Support\Facades\Log;

class ReviewCreatedListener
{
    /**
     * Handle the event.
     */
    public function handle(ReviewCreated $event): void
    {

        Log::info('Review Created event received', [
            'review_id' => $event->review->id,
            'user_id' => $event->user->id]
        );

        NotifyAdminAboutReview::dispatch($event->review)->afterCommit();
        NotifyUserAboutReview::dispatch($event->review)->afterCommit();
    }
}
