<?php

namespace App\Service;

use App\Models\Article;
use App\Models\Page;
use App\Models\Program;
use Illuminate\Support\Facades\Storage;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapServices
{
    public function generateSitemap()
    {
        $filePath = 'sitemap.xml';

        return Sitemap::create()
            ->add(Page::all())
            ->add(Article::all())
            ->add(Program::all())
            ->add(Url::create('contact'))
            ->add(Url::create('reviews'))
            ->writeToFile(Storage::disk('public')->path($filePath));
    }
}
