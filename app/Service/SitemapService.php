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
            foreach ($model::query()->where('published', true)->latest()->cursor() as $record) {
                $tag = $record->toSitemapTag();

                if ($tag->lastModificationDate?->isFuture()) {
                    $tag->lastModificationDate = null;
                }

                $sitemap->add($tag);
            }
        }

        foreach (['home', 'contact', 'articles', 'programs.index', 'reviews', 'terms-and-conditions'] as $route) {
            $sitemap->add(Url::create(route($route)));
        }

        $sitemap->writeToDisk('public', 'sitemap.xml', public: true);
    }
}
