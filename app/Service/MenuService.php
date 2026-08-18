<?php

namespace App\Service;

use App\Models\Article;
use App\Models\Page;
use App\Models\Program;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;

class MenuService
{
    private array $static_routes = [
        'contact' => [
            'name' => 'contact',
            'uri' => 'contact',
        ],
        'articles' => [
            'name' => 'articles',
            'uri' => 'articles',
        ],
        'programs' => [
            'name' => 'programs',
            'uri' => 'programs',
        ],
    ];

    public function routes()
    {
        return $this->models()
            ->concat($this->getWebRoutes())
            ->values();
    }

    public function getWebRoutes()
    {
        return collect(Route::getRoutes())
            ->filter(fn ($route) => in_array('GET', $route->methods(), true)
                && $route->getName()
                && $route->uri())
            ->map(fn ($route): array => [
                'name' => $route->getName(),
                'uri' => $route->uri(),
            ])
            ->values();
    }

    public function models(): array
    {
        $modelsItems = $this->getModels()
            ->flatMap(fn ($model) => $model->map(fn ($item) => [
                'name' => $item->title,
                'uri' => $this->modelUri($item),
            ]))
            ->filter(fn ($item): bool => $item['name']
                && $item['uri']
            );

        return $modelsItems
            ->concat($this->static_routes)
            ->concat($this->getWebRoutes())
            ->mapWithKeys(
                fn (array $item): array => [
                    $item['uri'] => "{$item['name']} - {$item['uri']}",
                ]
            )
            ->all();
    }

    public function getModels(): Collection
    {
        return collect([
            Page::query()->get(),
            Article::query()->get(),
            Program::query()->get(),
        ]);
    }

    public function options(): array
    {
        return $this->models();
    }

    private function modelUri(Model $model): string
    {
        return strtolower(class_basename($model)).'/'.$model->slug;
    }
}
