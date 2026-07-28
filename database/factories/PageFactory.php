<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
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
