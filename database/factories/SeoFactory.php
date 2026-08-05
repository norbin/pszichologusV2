<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SeoFactory extends Factory
{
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

    public function forSeoable($seoable): SeoFactory
    {
        return $this->state([
            'seoable_type' => get_class($seoable),
            'seoable_id' => $seoable->id,
        ]);
    }
}
