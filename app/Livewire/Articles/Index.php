<?php

namespace App\Livewire\Articles;

use App\Models\Article;
use Livewire\Component;

class Index extends Component
{
    public $articles;

    public function mount(): void
    {
        $this->articles = Article::with('images')->where('published', true)->latest()->get();
    }

    public function render()
    {
        return view('livewire.articles.index')
            ->with(['articles' => $this->articles])
            ->layout('layouts.visitor');
    }
}
