<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProgramFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->realText(30),
            'description' => $this->faker->realText(100),
            'date' => $this->faker->dateTimeBetween('now', '+300 days'),
            'location' => $this->faker->address(),
        ];
    }
}
