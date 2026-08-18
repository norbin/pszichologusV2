<?php

namespace App\Service;

use App\Models\Article;
use App\Models\Page;
use App\Models\Program;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapService
{
    public function generate(): void
    {
        $sitemap = Sitemap::create();

        foreach ([Page::class, Article::class, Program::class] as $model) {
            $sitemap->add(
                $model::query()
                    ->where('published', true)
                    ->latest()
                    ->cursor(),
            );
        }

        $sitemap
            ->add(Url::create(route('home')))
            ->add(Url::create(route('contact')))
            ->writeToDisk('public', 'sitemap.xml', public: true);
    }
}
