<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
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
