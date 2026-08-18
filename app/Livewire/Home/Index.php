<?php

namespace App\Livewire\Home;

use App\Models\Article;
use App\Models\FeatureImage;
use App\Models\Home;
use App\Models\Page;
use App\Models\Program;
use App\Models\Review;
use Livewire\Component;

class Index extends Component
{
    public function render(): mixed
    {
        $homes = Home::with('images')->get();
        $featureImageQuotes = FeatureImage::query()->get()->keyBy('quote');
        $pastevents = Program::query()
            ->pastProgram()
            ->orderBy('date')
            ->limit(1)
            ->get();
        $futureevents = Program::query()
            ->futureProgram()
            ->orderBy('date')
            ->limit(3)
            ->get();
        $articles = Article::latest()
            ->where('published', true)
            ->limit(5)
            ->get();
        $pages = Page::query()
            ->where('published', true)
            ->latest()
            ->limit(3)
            ->get();
        $reviews = Review::query()
            ->with(['user', 'images'])
            ->latestFirst()
            ->limit(3)
            ->get();

        return view('livewire.home.index')
            ->with('homes', $homes)
            ->with('featureImageQuotes', $featureImageQuotes)
            ->with('pastevents', $pastevents)
            ->with('futureevents', $futureevents)
            ->with('articles', $articles)
            ->with('pages', $pages)
            ->with('reviews', $reviews)
            ->layout('layouts.visitor');
    }
}
