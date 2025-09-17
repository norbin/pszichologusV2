<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class RoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $roles = [
            ['name' => 'admin', 'description' => 'Administrator with full access'],
            ['name' => 'editor', 'description' => 'Editor with limited content control'],
            ['name' => 'user', 'description' => 'Regular user with basic access'],
        ];

        $selected = $this->faker->randomElement($roles);

        return [
            'name' => $selected['name'],
            'description' => $selected['description'],
        ];
    }

    public function admin()
    {
        return $this->state([
            'name' => 'admin',
            'description' => 'Administrator with full access',
        ]);
    }

    public function editor()
    {
        return $this->state([
            'name' => 'editor',
            'description' => 'Editor with limited content control',
        ]);
    }

    public function user()
    {
        return $this->state([
            'name' => 'user',
            'description' => 'Regular user with basic access',
        ]);
    }
}
