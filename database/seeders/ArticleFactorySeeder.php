<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Image;
use App\Models\Link;
use App\Models\Seo;
use Illuminate\Database\Seeder;

class ArticleFactorySeeder extends Seeder
{
    public function run(): void
    {
        Article::factory()
            ->count(4)
            ->create()
            ->each(function (Article $article): void {
                Image::factory()->forImageable($article)->create();
                Link::factory()->forLinkable($article)->create();
                Seo::factory()->forSeoable($article)->create();
            });
    }
}
