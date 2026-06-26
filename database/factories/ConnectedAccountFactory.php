<?php

namespace Database\Factories;

use App\Models\ConnectedAccount;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ConnectedAccount>
 */
class ConnectedAccountFactory extends Factory
{
    protected $model = ConnectedAccount::class;

    public function definition(): array
    {
        $providers = array_keys(config('oauth.providers', ['github' => []]));

        return [
            'provider' => $this->faker->randomElement($providers),
            'provider_id' => $this->faker->numerify('########'),
            'name' => $this->faker->name(),
            'email' => $this->faker->safeEmail(),
            'avatar_path' => $this->faker->imageUrl(),
            'token' => Str::random(432),
            'refresh_token' => Str::random(432),
        ];
    }
}
