<?php

namespace Database\Factories;

use Faker\Provider\hu_HU\Text;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Page>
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
        $this->faker->addProvider(new Text($this->faker));

        return [
            'title' => $this->faker->realText(30),
            'content' => $this->faker->realText(5000),
            'published' => $this->faker->boolean(),
            'slug' => $this->faker->slug(),
        ];
    }
}
