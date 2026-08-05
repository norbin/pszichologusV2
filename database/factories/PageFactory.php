<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => str(fake()->sentence())->title()->toString(),
            'content' => '<p>'.e(fake()->realText(5000)).'</p>',
            'link' => fake()->optional()->url(),
            'published' => fake()->boolean(),
            'slug' => fake()->unique()->slug(),
        ];
    }
}
