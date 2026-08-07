<?php

namespace App\Jobs\Program;

use App\Mail\Program\SubscriptionMailToAdmins;
use App\Mail\Program\SubscriptionMailToUser;
use App\Models\Program;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ProgramSubscriptionJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 120;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Program $program,
        public User $subscriber
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        User::admins()
            ->select(['id', 'name', 'email'])
            ->each(function (User $admin): void {
                Mail::to($admin)->send(
                    new SubscriptionMailToAdmins(
                        $this->program,
                        $this->subscriber,
                    )
                );

                Log::info('Program subscription notification sent to admin.', [
                    'admin_id' => $admin->id,
                    'program_id' => $this->program->id,
                    'subscriber_id' => $this->subscriber->id,
                ]);
            });

        Mail::to($this->subscriber)->send(
            new SubscriptionMailToUser(
                $this->program,
                $this->subscriber,
            )
        );

        Log::info('Program subscription confirmation sent to user.', [
            'program_id' => $this->program->id,
            'subscriber_id' => $this->subscriber->id,
        ]);
    }
}
