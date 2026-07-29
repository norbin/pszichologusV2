<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->realText(30),
            'content' => $this->faker->realText(5000),
            'published' => $this->faker->boolean(),
            'slug' => $this->faker->slug(),
        ];
    }
}
