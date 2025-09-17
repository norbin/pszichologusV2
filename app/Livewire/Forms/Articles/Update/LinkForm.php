<?php

namespace App\Livewire\Forms\Articles\Update;

use App\Models\Article;
use App\Models\Link;
use Livewire\Attributes\Validate;
use Livewire\Form;

class LinkForm extends Form
{
    public ?Link $link = null;

    #[Validate('nullable|string')]
    public $name = null;

    #[Validate('nullable|url|max:255')]
    public $link_url = null;

    public function set_link(Link $link)
    {
        $this->link = $link;
        $this->name = $link->name;
        $this->link_url = $link->url;
    }

    public function update_link(Article $article)
    {
        if ($this->link_url) {
            $this->validate();

            if ($this->link) {
                // Update the existing link
                $this->link->update([
                    'name' => $this->name,
                    'url' => $this->link_url,
                    'linkable_id' => $article->id, // Use the passed Articles object
                    'linkable_type' => Article::class,
                ]);
            } else {
                // Create a new link if it doesn't exist
                $article->links()->create([
                    'name' => $this->name,
                    'url' => $this->link_url,
                ]);
            }
        }
    }
}
