<?php

namespace App\Livewire\Forms\Articles\Update;

use App\Models\Article;
use App\Models\Seo;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Form;

class SeoForm extends Form
{
    public ?Seo $seo = null;

    #[Validate('nullable|string')]
    public $description = null;

    #[Validate('nullable|string')]
    public $keywords = null;

    #[Validate('nullable|string')]
    public $robots = null;

    public function set_seo(Seo $seo)
    {
        $this->seo = $seo;
        $this->description = $seo->description;
        $this->keywords = $seo->keywords;
        $this->robots = $seo->robots;
    }

    public function update_seo(Article $article)
    {
        if ($this->seo) {
            $image = optional($article->images()->first())->canonical_url;

            $this->validate();

            $this->seo->update([
                'title' => $article->title,
                'description' => $this->description,
                'keywords' => $this->keywords,
                'author' => Auth::user()->name,
                'robots' => $this->robots,
                'image' => $image,
            ]);
        }
    }
}
