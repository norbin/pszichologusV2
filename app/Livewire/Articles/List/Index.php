<?php

namespace App\Livewire\Articles\List;

use App\Models\Article;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class Index extends Component
{
    use WithoutUrlPagination, WithPagination;

    public function render()
    {
        return view('livewire.articles.list.index')->with('articles', Article::paginate(10));
    }
}
