<?php

namespace App\Service;

use App\Models\Article;
use App\Models\Page;
use App\Models\Program;
use App\Models\Seo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

class SeoService
{
    public function getSeoData(Model $model): Collection
    {
        if ($model instanceof Page || $model instanceof Article || $model instanceof Program) {
            /** @var Seo $seo */
            $seo = $model->seo;
        } else {
            throw new ModelNotFoundException;
        }

        /** @var Seo|null $seo */
        $seo = $model->seo;

        $description = $this->normalizeDescription(
            $seo?->description ?? $this->getModelDescription($model)
        );

        $canonical = $this->getCanonicalUrl($model);
        $image = $seo?->image;

        return collect([
            'description' => $description,
            'keywords' => $seo?->keywords ?? config('seo.keywords'),
            'author' => $seo?->author ?? config('seo.author'),
            'robots' => $seo?->robots ?? config('seo.robots'),
            'image' => $image,
            'canonical' => $canonical,

            'og' => [
                'title' => $model->title,
                'description' => $description,
                'url' => $canonical,
                'image' => $image,
                'type' => 'website',
                'site_name' => config('app.name'),
                'locale' => config('app.locale'),
            ],
        ]);
    }

    private function getCanonicalUrl(Page|Article|Program $model): string
    {
        return match (true) {
            $model instanceof Page => route('pages.show', $model),
            $model instanceof Article => route('articles.show', $model),
            $model instanceof Program => route('programs.show', $model),
        };
    }

    private function getModelDescription(Page|Article|Program $model): string
    {
        $content = match (true) {
            $model instanceof Program => $model->description,
            default => $model->content,
        };

        return $this->normalizeDescription((string) $content);
    }

    private function normalizeDescription(?string $description): string
    {
        return Str::of((string) $description)
            ->stripTags()
            ->pipe(fn (Stringable $value): string => html_entity_decode(
                $value->toString(),
                ENT_QUOTES | ENT_HTML5,
                'UTF-8',
            ))
            ->squish()
            ->limit(160, '')
            ->toString();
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

    public function getSeoForPrograms()
    {
        return collect([
            'description' => e(config('seo.programs.description')),
            'keywords' => e(config('seo.keywords')),
            'author' => e(config('seo.author')),
            'robots' => e(config('seo.robots')),
            'image' => e(config('seo.programs.image')),
            'canonical' => e(config('app.url').'/programs'),
            'og' => [
                'title' => e(config('seo.programs.title')),
                'description' => e(config('seo.programs.description')),
                'url' => e(config('app.url').'/programs'),
                'image' => e(config('seo.programs.image')),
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
