<?php

namespace Database\Seeders;

use App\Models\Home;
use Illuminate\Database\Seeder;

class HomeFactorySeeder extends Seeder
{
    public function run(): void
    {
        Home::factory()->count(4)->create();
    }
}
