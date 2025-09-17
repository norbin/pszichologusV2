<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Seo>
 */
class SeoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(),
            'description' => $this->faker->realText(),
            'keywords' => $this->faker->realText(),
            'image' => $this->faker->imageUrl(),
            'author' => $this->faker->name(),
            'robots' => $this->faker->randomElement(['index', 'noindex', 'nofollow']),
            'seoable_type' => null,
            'seoable_id' => null,
        ];
    }

    public function forSeoable($seoable)
    {
        return $this->state([
            'seoable_type' => get_class($seoable),
            'seoable_id' => $seoable->id,
        ]);
    }
}
