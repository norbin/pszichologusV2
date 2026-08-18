<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Gati Norbert',
            'email' => 'test@example.com',
        ]);

        User::factory()->count(5)->create();

        $this->call([
            ContactFactorySeeder::class,
            MenuFactorySeeder::class,
            HomeFactorySeeder::class,
            PageFactorySeeder::class,
            ReviewFactorySeeder::class,
            ServiceCostSeeder::class,
            ShieldSeeder::class,
            FeatureImageSeeder::class,
            ArticleFactorySeeder::class,
            ProgramSeeder::class,
        ]);
    }
}
