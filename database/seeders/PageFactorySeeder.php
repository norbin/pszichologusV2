<?php

namespace Database\Seeders;

use App\Models\Image;
use App\Models\Link;
use App\Models\Page;
use App\Models\Seo;
use Illuminate\Database\Seeder;

class PageFactorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Page::factory()
            ->count(4)
            ->create()
            ->each(function (Page $page): void {
                Image::factory()->forImageable($page)->create();
                Link::factory()->forLinkable($page)->create();
                Seo::factory()->forSeoable($page)->create();
            });
    }
}
