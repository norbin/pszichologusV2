<?php

namespace App\Service;

use App\Models\Article;
use App\Models\Event;
use App\Models\Page;
use App\Models\Seo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class SeoService
{
    public function getSeoData(Model $model)
    {
        if ($model instanceof Page || $model instanceof Article || $model instanceof Event) {
            /** @var Seo $seo */
            $seo = $model->seo;
        } else {
            throw new ModelNotFoundException;
        }

        $image = $seo->image ?? false;

        return collect([
            'description' => e($seo->description),
            'keywords' => e($seo->keywords),
            'author' => e($seo->author),
            'robots' => e($seo->robots),
            'image' => e($seo->image),
            'canonical' => match (true) {
                $model instanceof Page => e(route('pages.show', $model->slug)),
                $model instanceof Article => e(route('articles.show', $model->slug)),
                $model instanceof Event => e(route('events.show', $model->slug)),
            },
            'og' => [
                'title' => e($model->title),
                'description' => e($seo->description),
                'url' => match (true) {
                    $model instanceof Page => e(route('pages.show', $model->slug)),
                    $model instanceof Article => e(route('articles.show', $model->slug)),
                    $model instanceof Event => e(route('events.show', $model->slug)),
                },
                'image' => e($image),
                'type' => 'website',
                'site_name' => e(config('app.name')),
                'locale' => e(config('app.faker_locale')),
            ],
        ]);
    }

    public function getSeoForReviews()
    {
        return collect([
            'description' => e(config('seo.reviews.description')),
            'keywords' => e(config('seo.keywords')),
            'author' => e(config('seo.author')),
            'robots' => e(config('seo.robots')),
            'image' => e(config('seo.reviews.image')),
            'canonical' => e(config('app.url').'/reviews'),
            'og' => [
                'title' => e(config('seo.reviews.title')),
                'description' => e(config('seo.reviews.description')),
                'url' => e(config('app.url').'/reviews'),
                'image' => e(config('seo.reviews.image')),
                'type' => 'website',
                'site_name' => e(config('app.name')),
                'locale' => e(config('app.faker_locale')),
            ],
        ]);
    }

    public function getSeoForArticles()
    {
        return collect([
            'description' => e(config('seo.articles.description')),
            'keywords' => e(config('seo.keywords')),
            'author' => e(config('seo.author')),
            'robots' => e(config('seo.robots')),
            'image' => null,
            'canonical' => e(config('app.url').'/articles'),
            'og' => [
                'title' => e(config('seo.articles.title')),
                'description' => e(config('seo.articles.description')),
                'url' => e(config('app.url').'/articles'),
                'image' => null,
                'type' => 'website',
                'site_name' => e(config('app.name')),
                'locale' => e(config('app.faker_locale')),
            ],
        ]);
    }

    public function getSeoForLandingPage()
    {
        return collect([
            'description' => e(config('seo.landing_page.description')),
            'keywords' => e(config('seo.keywords')),
            'author' => e(config('seo.author')),
            'robots' => e(config('seo.robots')),
            'image' => null,
            'canonical' => e(config('app.url').'/articles'),
            'og' => [
                'title' => e(config('seo.landing_page.title')),
                'description' => e(config('seo.landing_page.description')),
                'url' => e(config('app.url').'/articles'),
                'image' => null,
                'type' => 'website',
                'site_name' => e(config('app.name')),
                'locale' => e(config('app.faker_locale')),
            ],
        ]);
    }
}
