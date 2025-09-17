<?php

namespace App\Livewire\Articles\List;

use App\Models\Article;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class Row extends Component
{
    public $article;

    public function mount(Article $article)
    {
        $this->article = $article;
    }

    public function togglePublish()
    {
        $this->article->update(['published' => ! $this->article->published]);

        $title = $this->article->title;

        session()->flash('message', __("Article $title toggled published successfully."));

        Log::info("Article $title toggled published", ['page_id' => $this->article->id]);

        return redirect()->route('articles.list');
    }

    public function destroy()
    {
        $article = $this->article;

        $this->article->delete();

        if ($image = $this->article->images()->first()) {

            Storage::disk('local')->delete($image->full_path);
        }

        session()->flash('message', __("Article $article->title deleted successfully."));
        session()->flash('message-type', 'danger');

        Log::info("Article $article->title deleted", ['article_id' => $this->article->id]);

        return redirect()->route('articles.list');
    }

    public function render()
    {
        return view('livewire.articles.list.row')->with('article', $this->article);
    }
}
