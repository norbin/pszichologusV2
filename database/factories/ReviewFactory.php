<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'content' => $this->faker->realText(),
            'is_anonymous' => $this->faker->boolean(50),
            'anonymous_name' => $this->faker->name(),
            'rating' => $this->faker->numberBetween(1, 5),
        ];
    }
}
