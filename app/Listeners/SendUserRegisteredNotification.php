<?php

namespace App\Listeners;

use App\Jobs\User\UserRegisteredJob;
use App\Models\User;
use Filament\Auth\Events\Registered as FilamentRegistered;
use Illuminate\Auth\Events\Registered as LaravelRegistered;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;

class SendUserRegisteredNotification
{
    public function handle(FilamentRegistered|LaravelRegistered $event): void
    {
        $user = $this->userFromEvent($event);

        if (! $user instanceof User) {
            Log::warning('Registration event returned an unexpected model.', [
                'model' => get_debug_type($user),
            ]);

            return;
        }

        Log::info('User registration event received.', [
            'user_id' => $user->id,
            'user_email' => $user->email,
        ]);

        Bus::dispatch(new UserRegisteredJob($user));
    }

    private function userFromEvent(FilamentRegistered|LaravelRegistered $event): mixed
    {
        if ($event instanceof FilamentRegistered) {
            return $event->getUser();
        }

        return $event->user;
    }
}
