<?php

namespace App\Livewire\Forms\Articles\Update;

use App\Models\Article;
use Illuminate\Validation\Rule;
use Livewire\Form;

class ArticleForm extends Form
{
    public $title;

    public $content;

    public $published = false;

    public ?Article $article;

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'min:5',
                Rule::unique('pages')->ignore($this->article),
            ],
            'content' => 'required|string',
            'published' => 'boolean',
        ];
    }

    public function set_page(Article $article)
    {
        $this->article = $article;
        $this->title = $article->title;
        $this->content = $article->content;
        $this->published = $article->published;
    }

    public function update_page(Article $article)
    {
        $this->validate();

        $article->update([
            'title' => $this->title,
            'content' => $this->content,
            'published' => $this->published,
        ]);

        return $article;
    }
}
