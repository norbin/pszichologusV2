<?php

namespace App\Livewire\Forms\Pages\Update;

use App\Models\Page;
use Illuminate\Validation\Rule;
use Livewire\Form;

class PageForm extends Form
{
    public $title;

    public $content;

    public $published = false;

    public ?Page $page;

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'min:5',
                Rule::unique('pages')->ignore($this->page),
            ],
            'content' => 'required|string',
            'published' => 'boolean',
        ];
    }

    public function set_page(Page $page)
    {
        $this->page = $page;
        $this->title = $page->title;
        $this->content = $page->content;
        $this->published = $page->published;
    }

    public function update_page(Page $page)
    {
        $this->validate();

        $page->update([
            'title' => $this->title,
            'content' => $this->content,
            'published' => $this->published,
        ]);

        return $page;
    }
}
