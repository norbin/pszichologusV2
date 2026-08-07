<?php

namespace App\Events;

use App\Models\Program;
use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProgramUnsubscriber
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $program;

    public $user;

    /**
     * Create a new program instance.
     */
    public function __construct(Program $program, User $user)
    {
        $this->program = $program;
        $this->user = $user;
    }

    /**
     * Get the channels the program should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }
}
