<?php

namespace Database\Factories;

use App\Facades\MenusService;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class MenuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $route = MenusService::getWebRoutes()->random();

        return [
            'name' => $route['name'],
            'uri' => $route['uri'],
            'icon' => $this->faker->optional()->randomElement(['fa-home', 'fa-user']),
            'order_id' => $this->faker->randomNumber(),
        ];
    }
}
