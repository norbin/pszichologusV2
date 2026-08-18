<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuFactorySeeder extends Seeder
{
    public function run(): void
    {
        Menu::factory()->count(2)->create();
    }
}
