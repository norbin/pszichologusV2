<?php

namespace App\Events;

use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProgramSubscriber
{
    use Dispatchable, SerializesModels;

    /**
     * Create a new program instance.
     */
    public function __construct(public Program $program, public User $user) {}
}
