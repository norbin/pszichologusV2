<?php

namespace App\Jobs\User;

use App\Mail\User\RegisteredUserMail;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class UserRegisteredJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 60;

    public function __construct(
        public User $user,
    ) {}

    public function handle(): void
    {
        Log::info('Processing new-user admin notification job.', [
            'registered_user_id' => $this->user->id,
            'registered_user_email' => $this->user->email,
        ]);

        User::admins()
            ->select(['id', 'name', 'email'])
            ->each(function (User $admin): void {
                Mail::to($admin->email)
                    ->send(new RegisteredUserMail($this->user));

                Log::info('New-user notification sent to admin.', [
                    'admin_id' => $admin->id,
                    'admin_email' => $admin->email,
                    'registered_user_id' => $this->user->id,
                    'registered_user_email' => $this->user->email,
                ]);
            });
    }

    public function failed(Throwable $exception): void
    {
        Log::error('New-user notification job failed.', [
            'registered_user_id' => $this->user->id,
            'registered_user_email' => $this->user->email,
            'error' => $exception->getMessage(),
        ]);
    }
}
