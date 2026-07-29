<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class LinkFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'url' => $this->faker->url(),
            'linkable_id' => null,
            'linkable_type' => null,
        ];
    }

    public function forLinkable($linkable)
    {
        return $this->state([
            'linkable_id' => $linkable->id,
            'linkable_type' => get_class($linkable),
        ]);
    }
}
