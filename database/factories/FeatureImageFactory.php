<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class FeatureImageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'quote' => $this->faker->unique()->randomElement([
                'primary_feature',
                'secondary_feature',
                'quote_background',
            ]),
            'path' => 'feature-images/'.$this->faker->unique()->word().'.jpg',
            'alt' => $this->faker->sentence(3),
        ];
    }
}
