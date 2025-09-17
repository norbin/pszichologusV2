<?php

namespace App\Service;

use App\Models\Article;
use App\Models\Event;
use App\Models\Page;

class MenuService
{
    public function routes()
    {
        $web = $this->getWebRoutes();

        return $web->merge($this->models());
    }

    public function getWebRoutes()
    {
        return collect(\Illuminate\Support\Facades\Route::getRoutes())
            ->filter(function ($route) {
                return in_array('GET', $route->methods()) && $route->getName() && $route->uri();
            })
            ->map(function ($route) {
                return [
                    'name' => $route->getName(),
                    'uri' => $route->uri(),
                ];
            });
    }

    public function models()
    {
        $models = $this->getModels();

        $items = collect();

        foreach ($models as $model) {
            $mappedItems = $model->map(function ($item) {
                return [
                    'name' => $item->title,
                    'uri' => $item->getTable().'/'.$item->slug,
                ];
            });
            $items = $items->concat($mappedItems);
        }

        return $items;
    }

    public function getModels()
    {
        return collect([Page::all(), Article::all(), Event::all()]);
    }
}
