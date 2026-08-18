<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_factory_backed_records(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', [
            'name' => 'Gati Norbert',
            'email' => 'test@example.com',
        ]);

        $this->assertDatabaseCount('users', 6);
        $this->assertDatabaseCount('contacts', 2);
        $this->assertDatabaseCount('menus', 2);
        $this->assertDatabaseCount('homes', 4);
        $this->assertDatabaseCount('pages', 4);
        $this->assertDatabaseCount('reviews', 5);
        $this->assertDatabaseCount('service_costs', 4);
        $this->assertDatabaseCount('feature_images', 3);
        $this->assertDatabaseCount('articles', 4);
        $this->assertDatabaseCount('programs', 2);
        $this->assertDatabaseCount('images', 10);
        $this->assertDatabaseCount('links', 8);
        $this->assertDatabaseCount('seos', 10);
        $this->assertDatabaseCount('subscriptions', 2);
    }
}
