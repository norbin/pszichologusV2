<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class HomeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
            'url' => $this->faker->optional()->url(),
            'image' => $this->faker->optional()->imageUrl(1200, 800, 'wellness'),
        ];
    }
}
