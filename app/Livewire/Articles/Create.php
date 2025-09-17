<?php

namespace App\Livewire\Articles;

use App\Livewire\Forms\Articles\CreateForm;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    public CreateForm $form;

    public function mount()
    {
        $this->form->keywords = config('seo.keywords.default');
        $this->form->robots = config('seo.robots.default');
    }

    public function save()
    {
        $user = Auth::user();

        $article = $this->form->store($user);

        $this->form->store_image($article);

        $this->form->store_link($article);

        $this->form->store_seo($article);

        Log::info("Article $article->title created", ['id' => $article->id]);

        session()->flash('flash.banner', __("Article $article->title created"));

        return $this->redirect(route('articles.show', ['article' => $article]));
    }

    public function render()
    {
        return view('livewire.articles.create');
    }
}
