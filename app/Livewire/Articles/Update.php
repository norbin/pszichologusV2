<?php

namespace App\Livewire\Articles;

use App\Livewire\Forms\Articles\Update\ArticleForm;
use App\Livewire\Forms\Articles\Update\ImageForm;
use App\Livewire\Forms\Articles\Update\LinkForm;
use App\Livewire\Forms\Articles\Update\SeoForm;
use App\Models\Article;
use App\Models\Image;
use App\Models\Link;
use App\Models\Seo;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithFileUploads;

class Update extends Component
{
    use WithFileUploads;

    public Article $article;

    public ArticleForm $articleForm;

    public ImageForm $imageForm;

    public LinkForm $linkForm;

    public SeoForm $seoForm;

    public function mount(Article $article)
    {
        $this->article = $article->load(['images', 'links', 'seo']);

        $this->articleForm->set_page($article);

        $image = $this->article->images()->first();
        if ($image instanceof Image) {
            $this->imageForm->set_image($image);
        }

        $link = $this->article->links()->first();
        if ($link instanceof Link) {
            $this->linkForm->set_link($link);
        }

        $seo = $this->article->seo()->first();
        if ($seo instanceof Seo) {
            $this->seoForm->set_seo($seo);
        }
    }

    public function update()
    {
        $article = $this->articleForm->update_page($this->article);

        $this->linkForm->update_link($this->article);

        $this->imageForm->store_image($this->article);

        $this->seoForm->update_seo($this->article);

        Log::info("Article $article->title updated", ['id' => $article->id]);

        session()->flash('flash.banner', __("Article $article->title updated"));

        return $this->redirect(route('articles.show', ['article' => $article]));
    }

    public function deleteImage()
    {
        $this->imageForm->delete_image($this->article);

        Log::info('Image deleted', ['id' => $this->article->id]);

        session()->flash('flash.banner', __('Image for :title deleted', ['title' => $this->article->title]));

        return $this->redirect(route('articles.update', ['article' => $this->article]));
    }

    public function render()
    {
        return view('livewire.articles.update');
    }
}
