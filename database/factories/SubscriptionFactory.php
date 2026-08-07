<?php

namespace Database\Factories;

use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubscriptionFactory extends Factory
{
    public function definition(): array
    {

        return [
            'program_id' => null,
            'user_id' => null,
        ];
    }

    public function forProgram(Program $program): SubscriptionFactory
    {
        return $this->state([
            'program_id' => $program->id,
        ]);
    }

    public function forUser(User $user): SubscriptionFactory
    {
        return $this->state([
            'user_id' => $user->id,
        ]);
    }
}
