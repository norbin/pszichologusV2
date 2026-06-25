<?php

namespace App\Livewire\Home;

use App\Models\Article;
use App\Models\Event;
use App\Models\Home;
use App\Models\Page;
use App\Models\Review;
use Livewire\Component;

class Index extends Component
{
    public function render(): mixed
    {
        $homes = Home::latest()->get();
        $events = Event::query()
            ->whereDate('date', '>=', now())
            ->orderBy('date')
            ->limit(5)
            ->get();
        $articles = Article::latest()
            ->limit(5)
            ->get();
        $pages = Page::query()
            ->where('published', true)
            ->latest()
            //->limit(3)
            ->get();
        $reviews = Review::query()
            ->with(['user', 'images'])
            ->latestFirst()
            ->limit(3)
            ->get();

        return view('livewire.home.index')
            ->with('homes', $homes)
            ->with('events', $events)
            ->with('articles', $articles)
            ->with('pages', $pages)
            ->with('reviews', $reviews)
            ->layout('layouts.visitor');
    }
}
