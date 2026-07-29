<?php

namespace App\Livewire\Articles;

use App\Models\Article;
use Livewire\Component;

class Show extends Component
{
    public $article;

    public function mount(Article $article)
    {
        $this->article = $article->load(['images', 'links', 'seo']);
    }

    public function render()
    {
        abort_unless($this->article->published, 404);

        return view('livewire.articles.show')
            ->with(['article' => $this->article])
            ->layout('layouts.visitor');
    }
}
