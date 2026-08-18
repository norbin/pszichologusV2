<?php

namespace Database\Factories;

use App\Facades\MenusService;
use App\Filament\Resources\Menus\MenuResource;
use Illuminate\Database\Eloquent\Factories\Factory;

class MenuFactory extends Factory
{
    public function definition(): array
    {
        $routes = MenusService::models();
        $uri = $this->faker->randomElement(array_keys($routes));

        return [
            'name' => $routes[$uri],
            'uri' => $uri,
            'icon' => $this->faker->optional()->randomElement(MenuResource::getIconOptions()),
            'order_id' => $this->faker->randomNumber(),
        ];
    }
}
